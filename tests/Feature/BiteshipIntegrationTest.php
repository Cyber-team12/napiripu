<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BiteshipIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.biteship.api_key' => 'biteship_test.fake_jwt_token',
            'services.biteship.base_url' => 'https://api.biteship.com/v1',
            'services.biteship.origin_postal_code' => 10220,
            'services.biteship.webhook_secret' => '',
            'services.midtrans.server_key' => 'SB-Mid-server-fake',
            'services.midtrans.is_production' => false,
        ]);
    }

    private function createUser(string $role = 'customer'): User
    {
        return User::create([
            'name' => $role === 'admin' ? 'Admin Tester' : 'Ayu Tester',
            'email' => uniqid($role . '_') . '@example.com',
            'password' => 'password123',
            'role' => $role,
            'phone' => '081234567890',
            'address' => 'Jl. Braga No. 10',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40115',
        ]);
    }

    private function createProduct(int $weight = 350): Product
    {
        $category = Category::first() ?? Category::create([
            'name' => 'Merch',
            'slug' => 'merch',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'SVT Lightstick Keyring ' . uniqid(),
            'slug' => 'svt-keyring-' . uniqid(),
            'price' => 75000,
            'stock' => 10,
            'weight' => $weight,
            'status' => 'active',
        ]);
    }

    private function createOrder(User $customer, Product $product, string $status = 'processing'): Order
    {
        $order = Order::create([
            'order_number' => 'NP-' . strtoupper(uniqid()),
            'user_id' => $customer->id,
            'status' => $status,
            'subtotal' => $product->price,
            'discount_amount' => 0,
            'shipping_cost' => 11000,
            'total' => $product->price + 11000,
            'shipping_name' => $customer->name,
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Braga No. 10',
            'shipping_city' => 'Bandung',
            'shipping_province' => 'Jawa Barat',
            'shipping_postal_code' => '40115',
            'shipping_courier' => 'sicepat',
            'shipping_service' => 'reg',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
            'subtotal' => $product->price,
        ]);

        return $order;
    }

    public function test_authenticated_customer_can_search_areas_and_get_live_biteship_rates(): void
    {
        $customer = $this->createUser('customer');
        $product = $this->createProduct(400);

        $cart = Cart::create(['user_id' => $customer->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'price' => $product->price,
            'quantity' => 2,
        ]);

        Http::fake([
            'https://api.biteship.com/v1/maps/areas*' => Http::response([
                'success' => true,
                'areas' => [[
                    'id' => 'IDNP9IDNC22IDND2071IDZ40111',
                    'name' => 'Sumur Bandung, Bandung, Jawa Barat. 40111',
                    'postal_code' => 40111,
                    'administrative_division_level_1_name' => 'Jawa Barat',
                    'administrative_division_level_2_name' => 'Bandung',
                    'administrative_division_level_3_name' => 'Sumur Bandung',
                ]],
            ]),
            'https://api.biteship.com/v1/rates/couriers' => Http::response([
                'success' => true,
                'pricing' => [
                    [
                        'courier_code' => 'jne',
                        'courier_name' => 'JNE',
                        'courier_service_code' => 'reg',
                        'courier_service_name' => 'Reguler',
                        'duration' => '1 - 2 days',
                        'shipment_duration_range' => '1 - 2',
                        'price' => 12000,
                    ],
                    [
                        'courier_code' => 'sicepat',
                        'courier_name' => 'SiCepat',
                        'courier_service_code' => 'reg',
                        'courier_service_name' => 'Reguler',
                        'duration' => '2 - 3 days',
                        'shipment_duration_range' => '2 - 3',
                        'price' => 11000,
                    ],
                ],
            ]),
        ]);

        $areaRes = $this->actingAs($customer)->getJson(route('checkout.areas', ['q' => 'Bandung']));
        $areaRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('areas.0.id', 'IDNP9IDNC22IDND2071IDZ40111');

        $rateRes = $this->actingAs($customer)->postJson(route('checkout.rates'), [
            'destination_postal_code' => '40115',
        ]);
        $rateRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('weight', 800)
            ->assertJsonPath('rates.0.courier_code', 'sicepat')
            ->assertJsonPath('rates.0.price', 11000);
    }

    public function test_checkout_store_uses_live_biteship_rate_and_creates_midtrans_qris(): void
    {
        $customer = $this->createUser('customer');
        $product = $this->createProduct(300);

        $cart = Cart::create(['user_id' => $customer->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'price' => $product->price,
            'quantity' => 1,
        ]);

        Http::fake([
            'https://api.biteship.com/v1/rates/couriers' => Http::response([
                'success' => true,
                'pricing' => [[
                    'courier_code' => 'sicepat',
                    'courier_name' => 'SiCepat',
                    'courier_service_code' => 'reg',
                    'courier_service_name' => 'Reguler',
                    'duration' => '2 - 3 days',
                    'price' => 11000,
                ]],
            ]),
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'transaction_id' => 'mid-tx-999',
                'qr_string' => '000201010212',
                'expiry_time' => now()->addMinutes(15)->timezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
            ], 201),
        ]);

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'shipping_name' => 'Ayu Lestari',
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Braga No. 10',
            'shipping_city' => 'Bandung',
            'shipping_province' => 'Jawa Barat',
            'shipping_postal_code' => '40115',
            'shipping_courier' => 'sicepat',
            'shipping_service' => 'reg',
            'payment_method' => 'qris',
        ]);

        $response->assertRedirect();

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertSame(11000, $order->shipping_cost);
        $this->assertSame(86000, $order->total);
    }

    public function test_admin_can_book_and_sync_shipment_with_biteship(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');
        $product = $this->createProduct(350);
        $order = $this->createOrder($customer, $product, 'processing');

        $shipment = Shipment::create([
            'order_id' => $order->id,
            'courier_code' => 'sicepat',
            'courier_name' => 'SiCepat',
            'courier_service' => 'reg',
            'shipping_cost' => 11000,
            'weight' => 350,
            'status' => 'pending',
        ]);

        Http::fake([
            'https://api.biteship.com/v1/orders' => Http::response([
                'success' => true,
                'id' => 'bs_ord_123456',
                'status' => 'confirmed',
                'price' => 11000,
                'origin' => ['postal_code' => 10220],
                'destination' => ['area_id' => 'IDZ40115'],
                'courier' => [
                    'tracking_id' => 'bs_trk_987654',
                    'waybill_id' => '001122334455',
                    'company' => 'sicepat',
                    'type' => 'reg',
                    'link' => 'https://track.biteship.com/bs_trk_987654',
                    'history' => [[
                        'status' => 'confirmed',
                        'note' => 'Order diterima Biteship',
                        'updated_at' => '2026-12-05T09:30:00Z',
                    ]],
                ],
            ]),
            'https://api.biteship.com/v1/trackings/bs_trk_987654' => Http::response([
                'success' => true,
                'id' => 'bs_trk_987654',
                'order_id' => 'bs_ord_123456',
                'waybill_id' => '001122334455',
                'status' => 'inTransit',
                'link' => 'https://track.biteship.com/bs_trk_987654',
                'history' => [
                    [
                        'status' => 'confirmed',
                        'note' => 'Order diterima Biteship',
                        'updated_at' => '2026-12-05T09:30:00Z',
                    ],
                    [
                        'status' => 'inTransit',
                        'note' => 'Paket sedang menuju Hub Bandung',
                        'updated_at' => '2026-12-05T11:00:00Z',
                    ],
                ],
            ]),
        ]);

        $bookRes = $this->actingAs($admin)->post(route('admin.shipping.book-biteship', $shipment));
        $bookRes->assertRedirect()->assertSessionHas('success');

        $shipment->refresh();
        $this->assertSame('bs_ord_123456', $shipment->biteship_order_id);
        $this->assertSame('bs_trk_987654', $shipment->biteship_tracking_id);
        $this->assertSame('001122334455', $shipment->tracking_number);
        $this->assertSame('https://track.biteship.com/bs_trk_987654', $shipment->tracking_url);
        $this->assertSame('10220', $shipment->origin_postal_code);

        $syncRes = $this->actingAs($admin)->post(route('admin.shipping.sync-biteship', $shipment));
        $syncRes->assertRedirect()->assertSessionHas('success');

        $shipment->refresh();
        $order->refresh();

        $this->assertSame('in_transit', $shipment->status);
        $this->assertSame('shipped', $order->status);
        $this->assertNotNull($shipment->shipped_at);
        $this->assertCount(2, $shipment->tracking_history ?? []);
    }

    public function test_customer_can_refresh_live_tracking_and_cannot_access_admin_biteship_actions(): void
    {
        $customer = $this->createUser('customer');
        $product = $this->createProduct(250);
        $order = $this->createOrder($customer, $product, 'shipped');

        $shipment = Shipment::create([
            'order_id' => $order->id,
            'courier_code' => 'jne',
            'courier_name' => 'JNE Express',
            'courier_service' => 'REG',
            'biteship_order_id' => 'bs_ord_cust_1',
            'biteship_tracking_id' => 'bs_trk_cust_1',
            'tracking_number' => 'JNE-009988',
            'shipping_cost' => 12000,
            'weight' => 250,
            'status' => 'in_transit',
        ]);

        Http::fake([
            'https://api.biteship.com/v1/trackings/bs_trk_cust_1' => Http::response([
                'success' => true,
                'id' => 'bs_trk_cust_1',
                'order_id' => 'bs_ord_cust_1',
                'waybill_id' => 'JNE-009988',
                'status' => 'delivered',
                'history' => [[
                    'status' => 'delivered',
                    'note' => 'Diterima oleh Ayu Lestari',
                    'updated_at' => '2026-12-05T15:00:00Z',
                ]],
            ]),
        ]);

        $this->actingAs($customer)
            ->postJson(route('admin.shipping.book-biteship', $shipment))
            ->assertForbidden();

        $refreshRes = $this->actingAs($customer)->postJson(route('orders.refresh-tracking', $order));
        $refreshRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('order_status', 'delivered');

        $this->assertSame('delivered', $shipment->fresh()->status);
        $this->assertNotNull($shipment->fresh()->delivered_at);
    }

    public function test_biteship_webhook_handles_test_ping_signature_check_and_status_updates(): void
    {
        $customer = $this->createUser('customer');
        $product = $this->createProduct(250);
        $order = $this->createOrder($customer, $product, 'processing');

        $shipment = Shipment::create([
            'order_id' => $order->id,
            'courier_code' => 'sicepat',
            'courier_name' => 'SiCepat',
            'courier_service' => 'reg',
            'biteship_order_id' => 'bs_ord_wh_1',
            'shipping_cost' => 11000,
            'weight' => 250,
            'status' => 'pending',
        ]);

        // Empty ping when saving webhook URL in Biteship dashboard
        $this->postJson(route('biteship.webhook'), [])
            ->assertOk()
            ->assertJsonPath('success', true);

        // Enforce optional webhook secret
        config(['services.biteship.webhook_secret' => 'topsecret-biteship']);
        $this->postJson(route('biteship.webhook'), ['event' => 'order.status'])
            ->assertForbidden();

        // Valid signature + waybill & status update
        $this->withHeader('X-Biteship-Signature', 'topsecret-biteship')
            ->postJson(route('biteship.webhook'), [
                'event' => 'order.status',
                'order_id' => 'bs_ord_wh_1',
                'waybill_id' => 'SC-WH-778899',
                'courier_tracking_id' => 'bs_trk_wh_1',
                'status' => 'dropping_off',
                'history' => [[
                    'status' => 'dropping_off',
                    'note' => 'Kurir sedang mengantar paket ke alamat penerima',
                    'updated_at' => '2026-12-05T13:15:00Z',
                ]],
            ])
            ->assertOk()
            ->assertJsonPath('matched', true)
            ->assertJsonPath('shipment_status', 'in_transit');

        $shipment->refresh();
        $order->refresh();

        $this->assertSame('SC-WH-778899', $shipment->tracking_number);
        $this->assertSame('bs_trk_wh_1', $shipment->biteship_tracking_id);
        $this->assertSame('in_transit', $shipment->status);
        $this->assertSame('shipped', $order->status);
    }
}
