<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Promotion;
use App\Models\User;
use App\Support\SafeCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCustomerManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'customer', array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => $role === 'admin' ? 'Admin Tester' : 'Customer Tester',
            'email' => uniqid($role.'_').'@example.com',
            'password' => 'secret1234',
            'role' => $role,
            'phone' => '081234567890',
            'address' => 'Jl. Mawar No. 1',
            'city' => 'Jakarta Selatan',
            'province' => 'DKI Jakarta',
            'postal_code' => '12345',
        ], $overrides));
    }

    public function test_admin_can_update_customer_without_changing_password_when_blank(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer', [
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
            'password' => 'oldpass123',
        ]);
        $originalHash = $customer->password;

        $response = $this->actingAs($admin)->put(route('admin.customers.update', $customer), [
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
            'phone' => '08999999999',
            'address' => 'Jl. Melati No. 99',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40111',
            'password' => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $customer->refresh();
        $this->assertSame('Nama Baru', $customer->name);
        $this->assertSame('baru@example.com', $customer->email);
        $this->assertSame('08999999999', $customer->phone);
        $this->assertSame('Bandung', $customer->city);
        $this->assertSame($originalHash, $customer->password);
    }

    public function test_admin_can_update_customer_password_and_rejects_duplicate_email(): void
    {
        $admin = $this->createUser('admin');
        $other = $this->createUser('customer', ['email' => 'taken@example.com']);
        $customer = $this->createUser('customer', ['email' => 'target@example.com']);

        $dupResponse = $this->actingAs($admin)->put(route('admin.customers.update', $customer), [
            'name' => 'Test',
            'email' => $other->email,
        ]);
        $dupResponse->assertSessionHasErrors(['email']);

        $okResponse = $this->actingAs($admin)->put(route('admin.customers.update', $customer), [
            'name' => 'Updated Pass',
            'email' => 'target@example.com',
            'password' => 'newpass1234',
        ]);
        $okResponse->assertRedirect();
        $customer->refresh();
        $this->assertTrue(Hash::check('newpass1234', $customer->password));
    }

    public function test_admin_can_delete_customer_with_orders(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');

        Order::create([
            'order_number' => 'NPP-TEST-001',
            'user_id' => $customer->id,
            'status' => 'completed',
            'subtotal' => 50000,
            'discount_amount' => 0,
            'shipping_cost' => 10000,
            'total' => 60000,
            'shipping_name' => $customer->name,
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Test',
            'shipping_city' => 'Jakarta',
            'shipping_province' => 'DKI Jakarta',
            'shipping_postal_code' => '12345',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.customers.destroy', $customer));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $customer->id]);
        $this->assertDatabaseMissing('orders', ['order_number' => 'NPP-TEST-001']);
    }

    public function test_deleting_a_customer_only_releases_their_unpaid_reservations_once(): void
    {
        $customer = $this->createUser();
        $other = $this->createUser();
        $product = Category::create(['name' => 'Merch', 'slug' => 'merch'])
            ->products()->create([
                'name' => 'Pin', 'slug' => 'pin', 'price' => 25000, 'stock' => 12, 'sold_count' => 8,
            ]);
        $promo = Promotion::create([
            'name' => 'Promo toko', 'code' => 'TOKO', 'type' => 'fixed', 'value' => 5000,
            'usage_count' => 4, 'per_user_limit' => 3,
        ]);

        foreach ([
            [$customer, 'pending', 'pending', 2],
            [$customer, 'pending', null, 1],
            [$customer, 'completed', 'paid', 3],
            [$customer, 'cancelled', 'expired', 1],
            [$other, 'pending', 'pending', 2],
        ] as [$buyer, $status, $paymentStatus, $quantity]) {
            $subtotal = $product->price * $quantity;
            $order = $buyer->orders()->create([
                'order_number' => Order::generateOrderNumber(), 'status' => $status,
                'promotion_id' => $promo->id, 'subtotal' => $subtotal, 'discount_amount' => $promo->value,
                'shipping_cost' => 0, 'total' => $subtotal - $promo->value,
                'shipping_name' => $buyer->name, 'shipping_phone' => $buyer->phone,
                'shipping_address' => $buyer->address, 'shipping_city' => $buyer->city,
                'shipping_province' => $buyer->province, 'shipping_postal_code' => $buyer->postal_code,
            ]);
            $order->items()->create([
                'product_id' => $product->id, 'product_name' => $product->name,
                'quantity' => $quantity, 'price' => $product->price, 'subtotal' => $subtotal,
            ]);
            if ($paymentStatus !== null) {
                $order->payment()->create([
                    'payment_method' => 'qris', 'amount' => $order->total, 'status' => $paymentStatus,
                ]);
            }
        }

        // A storefront read during deletion may still see the stock before the transaction commits.
        User::deleting(function (): void {
            Cache::put(SafeCache::KEY_STOREFRONT, ['stock' => 12]);
        });
        $url = route('admin.customers.destroy', $customer);
        $this->actingAs($this->createUser('admin'))->delete($url)->assertSessionHas('success');
        $this->delete($url)->assertNotFound();

        $this->assertSame(15, $product->refresh()->stock);
        $this->assertSame(5, $product->sold_count);
        $this->assertSame(2, $promo->refresh()->usage_count);
        $this->assertDatabaseMissing('orders', ['user_id' => $customer->id]);
        $this->assertDatabaseHas('orders', ['user_id' => $other->id, 'status' => 'pending']);
        $this->assertFalse(Cache::has(SafeCache::KEY_STOREFRONT));
    }

    public function test_admin_cannot_edit_or_delete_admin_user_via_customer_routes(): void
    {
        $admin = $this->createUser('admin');
        $otherAdmin = $this->createUser('admin');

        $this->actingAs($admin)
            ->put(route('admin.customers.update', $otherAdmin), [
                'name' => 'Hijack',
                'email' => $otherAdmin->email,
            ])
            ->assertNotFound();

        $this->actingAs($admin)
            ->delete(route('admin.customers.destroy', $otherAdmin))
            ->assertNotFound();
    }

    public function test_non_admin_cannot_update_or_delete_customers(): void
    {
        $customer = $this->createUser('customer');
        $target = $this->createUser('customer', ['name' => 'Keep Intact']);

        $this->actingAs($customer)
            ->put(route('admin.customers.update', $target), [
                'name' => 'Nope',
                'email' => $target->email,
            ])
            ->assertRedirect(route('home'));

        $this->actingAs($customer)
            ->delete(route('admin.customers.destroy', $target))
            ->assertRedirect(route('home'));

        $this->actingAs($customer)
            ->putJson(route('admin.customers.update', $target), [
                'name' => 'Nope',
                'email' => $target->email,
            ])
            ->assertForbidden();

        $this->actingAs($customer)
            ->deleteJson(route('admin.customers.destroy', $target))
            ->assertForbidden();

        $target->refresh();
        $this->assertSame('Keep Intact', $target->name);
        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }
}
