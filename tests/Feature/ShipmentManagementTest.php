<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\User;
use App\Services\OrderPaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentManagementTest extends TestCase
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

    private function createProduct(array $overrides = []): Product
    {
        $category = Category::first() ?? Category::create([
            'name' => 'Merch',
            'slug' => 'merch',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Wonwoo Keychain ' . uniqid(),
            'slug' => 'wonwoo-keychain-' . uniqid(),
            'price' => 45000,
            'stock' => 20,
            'weight' => 300,
            'status' => 'active',
        ], $overrides));
    }

    private function createOrderWithItems(User $user, Product $product, string $status = 'confirmed', int $qty = 2): Order
    {
        $subtotal = $product->price * $qty;

        $order = Order::create([
            'order_number' => 'NP-' . strtoupper(uniqid()),
            'user_id' => $user->id,
            'status' => $status,
            'subtotal' => $subtotal,
            'discount_amount' => 0,
            'shipping_cost' => 15000,
            'total' => $subtotal + 15000,
            'shipping_name' => $user->name,
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Melati No. 17',
            'shipping_city' => 'Bandung',
            'shipping_province' => 'Jawa Barat',
            'shipping_postal_code' => '40132',
            'shipping_courier' => 'jne',
            'shipping_service' => 'REG',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => $product->price,
            'quantity' => $qty,
            'subtotal' => $subtotal,
        ]);

        return $order;
    }

    public function test_admin_can_create_shipment_for_confirmed_order_with_calculated_weight(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');
        $product = $this->createProduct(['weight' => 350]);
        $order = $this->createOrderWithItems($customer, $product, 'confirmed', 2);

        $response = $this->actingAs($admin)->post(route('admin.shipping.store'), [
            'order_id' => $order->id,
            'courier_code' => 'sicepat',
            'courier_service' => 'BEST',
            'tracking_number' => 'SC-99887766',
            'shipping_cost' => 13000,
            'weight' => 700,
            'estimated_days' => 2,
            'status' => 'pending',
            'notes' => 'Siap pickup sore',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $order->refresh();
        $shipment = $order->shipment;

        $this->assertNotNull($shipment);
        $this->assertSame('sicepat', $shipment->courier_code);
        $this->assertSame('SiCepat', $shipment->courier_name);
        $this->assertSame('BEST', $shipment->courier_service);
        $this->assertSame('SC-99887766', $shipment->tracking_number);
        $this->assertSame(700, $shipment->weight);
        $this->assertSame(2, $shipment->estimated_days);
        $this->assertSame('pending', $shipment->status);
        $this->assertSame('processing', $order->status);
        $this->assertSame('sicepat', $order->shipping_courier);
        $this->assertCount(1, $shipment->tracking_history ?? []);
    }

    public function test_admin_cannot_create_shipment_for_cancelled_order(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');
        $product = $this->createProduct();
        $order = $this->createOrderWithItems($customer, $product, 'cancelled', 1);

        $response = $this->actingAs($admin)->post(route('admin.shipping.store'), [
            'order_id' => $order->id,
            'courier_code' => 'jne',
            'courier_service' => 'REG',
            'status' => 'pending',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertNull($order->fresh()->shipment);
    }

    public function test_admin_can_update_shipment_and_sync_order_status_and_timeline(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');
        $product = $this->createProduct(['weight' => 250]);
        $order = $this->createOrderWithItems($customer, $product, 'processing', 1);

        $shipment = Shipment::create([
            'order_id' => $order->id,
            'courier_code' => 'jne',
            'courier_name' => 'JNE Express',
            'courier_service' => 'REG',
            'shipping_cost' => 15000,
            'weight' => 250,
            'status' => 'pending',
        ]);

        $resTransit = $this->actingAs($admin)->patch(route('admin.shipping.update', $shipment), [
            'courier_code' => 'jnt',
            'courier_service' => 'EZ',
            'tracking_number' => 'JP-12345678',
            'weight' => 300,
            'estimated_days' => 2,
            'status' => 'in_transit',
            'history_location' => 'Hub Jakarta',
            'history_note' => 'Paket berangkat ke Bandung',
        ]);

        $resTransit->assertRedirect();
        $shipment->refresh();
        $order->refresh();

        $this->assertSame('jnt', $shipment->courier_code);
        $this->assertSame('J&T Express', $shipment->courier_name);
        $this->assertSame('EZ', $shipment->courier_service);
        $this->assertSame('JP-12345678', $shipment->tracking_number);
        $this->assertSame(300, $shipment->weight);
        $this->assertSame('in_transit', $shipment->status);
        $this->assertNotNull($shipment->shipped_at);
        $this->assertSame('shipped', $order->status);
        $this->assertCount(1, $shipment->tracking_history ?? []);
        $this->assertSame('Hub Jakarta', $shipment->tracking_history[0]['location']);

        $resDelivered = $this->actingAs($admin)->patch(route('admin.shipping.update', $shipment), [
            'courier_code' => 'jnt',
            'courier_service' => 'EZ',
            'tracking_number' => 'JP-12345678',
            'status' => 'delivered',
        ]);

        $resDelivered->assertRedirect();
        $shipment->refresh();
        $order->refresh();

        $this->assertSame('delivered', $shipment->status);
        $this->assertNotNull($shipment->delivered_at);
        $this->assertSame('delivered', $order->status);
        $this->assertCount(2, $shipment->tracking_history ?? []);
    }

    public function test_payment_confirmation_automatically_creates_shipment_record(): void
    {
        $customer = $this->createUser('customer');
        $product = $this->createProduct(['weight' => 400]);
        $order = $this->createOrderWithItems($customer, $product, 'pending', 2);

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'qris',
            'payment_channel' => 'midtrans_qris',
            'amount' => $order->total,
            'status' => 'pending',
        ]);

        app(OrderPaymentService::class)->handleMidtransNotification($order, [
            'transaction_status' => 'settlement',
            'transaction_id' => 'midtrans-tx-001',
        ]);

        $order->refresh();
        $shipment = $order->shipment;

        $this->assertSame('confirmed', $order->status);
        $this->assertNotNull($shipment);
        $this->assertSame(800, $shipment->weight);
        $this->assertSame('pending', $shipment->status);
        $this->assertCount(1, $shipment->tracking_history ?? []);
    }

    public function test_admin_payment_verify_automatically_creates_shipment_record(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');
        $product = $this->createProduct(['weight' => 0]);
        $order = $this->createOrderWithItems($customer, $product, 'pending', 2);

        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'qris',
            'payment_channel' => 'midtrans_qris',
            'amount' => $order->total,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.payments.verify', $payment), [
            'status' => 'paid',
        ]);

        $response->assertRedirect();
        $order->refresh();

        $this->assertSame('confirmed', $order->status);
        $this->assertNotNull($order->shipment);
        // Falls back cleanly to 250g * 2 = 500g when product weight is 0
        $this->assertSame(500, $order->shipment->weight);
    }

    public function test_customer_can_track_own_order_and_cannot_access_admin_shipping(): void
    {
        $customer = $this->createUser('customer');
        $product = $this->createProduct();
        $order = $this->createOrderWithItems($customer, $product, 'shipped', 1);

        Shipment::create([
            'order_id' => $order->id,
            'courier_code' => 'jne',
            'courier_name' => 'JNE Express',
            'courier_service' => 'REG',
            'tracking_number' => 'JNE-11223344',
            'shipping_cost' => 15000,
            'weight' => 250,
            'status' => 'in_transit',
        ]);

        $this->actingAs($customer)
            ->get(route('orders.track', $order))
            ->assertOk();

        $this->actingAs($customer)
            ->get(route('admin.shipping.index'))
            ->assertRedirect(route('home'));

        $this->actingAs($customer)
            ->getJson(route('admin.shipping.index'))
            ->assertForbidden();
    }
}
