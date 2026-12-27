<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use App\Support\SafeCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class CustomerAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_and_signs_in_a_customer(): void
    {
        Cache::put(SafeCache::KEY_DASHBOARD, ['stats' => ['total_customers' => 0]], 120);

        $this->get(route('register'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Auth/Register'));

        $this->post(route('register'), [
            'name' => 'Rani',
            'email' => 'rani@example.test',
            'phone' => '081234567890',
            'password' => 'register-test-123',
            'password_confirmation' => 'register-test-123',
        ])->assertSessionHasNoErrors()->assertRedirectToRoute('home');

        $customer = User::where('email', 'rani@example.test')->sole();
        $this->assertSame('customer', $customer->role);
        $this->assertSame('081234567890', $customer->phone);
        $this->assertAuthenticatedAs($customer);
        $this->assertFalse(Cache::has(SafeCache::KEY_DASHBOARD));
    }

    public function test_customer_login_returns_to_the_intended_page_and_logout_returns_home(): void
    {
        $customer = User::factory()->create();

        $this->get(route('login'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Auth/Login'));

        $this->withSession(['url.intended' => route('cart.index')])
            ->post(route('login'), ['email' => $customer->email, 'password' => 'password'])
            ->assertSessionHasNoErrors()
            ->assertRedirectToRoute('cart.index');
        $this->assertAuthenticatedAs($customer);

        $this->post(route('logout'))->assertRedirectToRoute('home');
        $this->assertGuest();
    }

    public function test_admin_login_opens_the_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->post(route('login'), ['email' => $admin->email, 'password' => 'password'])
            ->assertSessionHasNoErrors()
            ->assertRedirectToRoute('admin.dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_updated_contact_details_are_shown_after_reloading_the_profile(): void
    {
        $customer = User::factory()->create();
        Cache::put(SafeCache::KEY_DASHBOARD, ['recentOrders' => []], 120);
        Cache::put(SafeCache::KEY_ANALYTICS, ['transactions' => []], 300);
        $profile = [
            'name' => 'Rani K.',
            'email' => 'rani.k@example.test',
            'phone' => '081234000001',
            'address' => 'Jl. Anggrek No. 2',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40132',
        ];

        $this->actingAs($customer)->put(route('profile.update'), $profile)
            ->assertSessionHasNoErrors()
            ->assertRedirectToRoute('profile.index');
        $this->assertDatabaseHas('users', ['id' => $customer->id, ...$profile]);
        $this->assertFalse(Cache::has(SafeCache::KEY_DASHBOARD));
        $this->assertFalse(Cache::has(SafeCache::KEY_ANALYTICS));
        $this->get(route('profile.index'))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('user.name', $profile['name'])
            ->where('user.email', $profile['email'])
            ->where('user.address', $profile['address'])
        );
    }

    public function test_customer_can_change_their_password_and_stay_signed_in(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->put(route('profile.password'), [
            'current_password' => 'password',
            'password' => 'updated-password-456',
            'password_confirmation' => 'updated-password-456',
        ])->assertSessionHasNoErrors()->assertRedirectToRoute('profile.index');

        $this->assertTrue(Hash::check('updated-password-456', $customer->fresh()->password));
        $this->assertAuthenticatedAs($customer);
    }

    private function createOrder(User $customer, string $status): Order
    {
        return $customer->orders()->create([
            'order_number' => Order::generateOrderNumber(),
            'status' => $status,
            'subtotal' => 45000,
            'shipping_cost' => 15000,
            'total' => 60000,
            'shipping_name' => $customer->name,
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Melati No. 17',
            'shipping_city' => 'Bandung',
            'shipping_province' => 'Jawa Barat',
            'shipping_postal_code' => '40132',
        ]);
    }

    public function test_profile_counts_orders_beyond_the_ten_latest_rows(): void
    {
        $customer = User::factory()->create();
        $this->createOrder(User::factory()->create(), 'shipped');
        $this->createOrder($customer, 'processing');
        $this->travel(1)->minute();
        foreach (range(1, 9) as $i) {
            $this->createOrder($customer, 'completed');
        }
        $this->createOrder($customer, 'shipped');

        $this->actingAs($customer)->get(route('profile.index'))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->has('orders', 10)
                ->where('orderStats.total', 11)
                ->where('orderStats.in_transit', 2)
            );
    }

    public function test_profile_reflects_an_expired_payment_without_contacting_midtrans(): void
    {
        Http::preventStrayRequests();
        $customer = User::factory()->create();
        $order = $this->createOrder($customer, 'pending');
        $order->payment()->create([
            'payment_method' => 'qris', 'amount' => $order->total,
            'status' => 'pending', 'expired_at' => now()->subMinute(),
        ]);

        $this->actingAs($customer)->get(route('profile.index'))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('orders.0.status', 'cancelled')
                ->where('orders.0.payment.status', 'expired')
            );
        Http::assertNothingSent();
    }

    public function test_profile_order_history_and_tracking_show_the_same_shipment(): void
    {
        Http::preventStrayRequests();
        $customer = User::factory()->create();
        $order = $this->createOrder($customer, 'shipped');
        $shipment = $order->shipment()->create([
            'courier_code' => 'jne',
            'tracking_number' => 'JNE-123456',
            'status' => 'in_transit',
        ]);

        $this->actingAs($customer)->get(route('profile.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Customer/Profile')
                ->where('user.email', $customer->email)
                ->where('orders.0.order_number', $order->order_number)
                ->where('orders.0.shipment.tracking_number', $shipment->tracking_number)
            );

        $this->get(route('orders.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Customer/Orders')
                ->where('orders.data.0.id', $order->id)
                ->where('orders.data.0.shipment.tracking_number', $shipment->tracking_number)
            );

        $this->getJson(route('orders.lookup', $order->order_number))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('order.order_number', $order->order_number)
            ->assertJsonPath('order.shipment.tracking_number', $shipment->tracking_number)
            ->assertJsonPath('order.shipment.status', 'in_transit');

        $this->get(route('orders.track', $order))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Customer/OrderTracking')
                ->where('order.order_number', $order->order_number)
                ->where('order.shipment.tracking_number', $shipment->tracking_number)
                ->where('order.shipment.status', 'in_transit')
            );
    }
}
