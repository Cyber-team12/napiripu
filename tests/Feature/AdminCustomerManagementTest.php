<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCustomerManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'customer', array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => $role === 'admin' ? 'Admin Tester' : 'Customer Tester',
            'email' => uniqid($role . '_') . '@example.com',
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
