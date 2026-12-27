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
use App\Services\OrderPaymentService;
use App\Services\OrderShipmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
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
            'email' => uniqid($role.'_').'@example.com',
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
            'name' => 'SVT Lightstick Keyring '.uniqid(),
            'slug' => 'svt-keyring-'.uniqid(),
            'price' => 75000,
            'stock' => 10,
            'weight' => $weight,
            'status' => 'active',
        ]);
    }

    private function createOrder(User $customer, Product $product, string $status = 'processing'): Order
    {
        $order = Order::create([
            'order_number' => 'NP-'.strtoupper(uniqid()),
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

    public function test_area_search_provides_a_retry_delay_and_recovers_after_the_minute(): void
    {
        $this->freezeTime();
        Http::preventStrayRequests();
        config(['services.biteship.api_key' => '']);
        $this->actingAs($this->createUser());
        $url = route('checkout.areas', ['q' => 'Bandung']);

        for ($i = 0; $i < 10; $i++) {
            $this->getJson($url)->assertOk();
        }

        $this->travel(15)->seconds();
        $this->getJson($url)->assertTooManyRequests()->assertHeader('Retry-After', '45');
        $this->travel(45)->seconds();
        $this->getJson($url)->assertOk();
    }

    public static function changedRates(): array
    {
        return [
            'price changed' => ['reg', 14000],
            'only a different service is available' => ['best', 11000],
        ];
    }

    #[DataProvider('changedRates')]
    public function test_checkout_requires_a_new_selection_when_the_quoted_rate_changes(string $service, int $price): void
    {
        $customer = $this->createUser();
        $product = $this->createProduct();
        $cart = $customer->cart()->create();
        $cart->items()->create(['product_id' => $product->id, 'price' => $product->price, 'quantity' => 1]);
        Http::preventStrayRequests();
        Http::fake([
            'https://api.biteship.com/v1/rates/couriers' => Http::response([
                'success' => true,
                'pricing' => [[
                    'courier_code' => 'sicepat', 'courier_service_code' => $service, 'price' => $price,
                ]],
            ]),
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201', 'transaction_id' => 'mid-quote', 'qr_string' => '000201010212',
            ], 201),
        ]);

        $this->actingAs($customer)->post(route('checkout.store'), [
            'shipping_name' => $customer->name, 'shipping_phone' => $customer->phone,
            'shipping_address' => $customer->address, 'shipping_city' => $customer->city,
            'shipping_province' => $customer->province, 'shipping_postal_code' => $customer->postal_code,
            'shipping_courier' => 'sicepat', 'shipping_service' => 'reg', 'expected_shipping_cost' => 11000,
            'payment_method' => 'qris',
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $cart->items()->count());
        $this->assertSame(10, $product->refresh()->stock);
        Http::assertNotSent(fn ($request) => str_ends_with($request->url(), '/v2/charge'));
    }

    public function test_cart_edited_while_waiting_for_shipping_keeps_the_new_quantity_without_charging(): void
    {
        $customer = $this->createUser();
        $product = $this->createProduct();
        $cart = $customer->cart()->create();
        $item = $cart->items()->create(['product_id' => $product->id, 'price' => $product->price, 'quantity' => 1]);
        Http::preventStrayRequests();
        Http::fake([
            'https://api.biteship.com/v1/rates/couriers' => function () use ($item) {
                // Another tab updated the cart while the courier was calculating the price.
                $item->update(['quantity' => 2]);

                return Http::response(['success' => true, 'pricing' => [[
                    'courier_code' => 'jne', 'courier_service_code' => 'reg', 'price' => 15000,
                ]]]);
            },
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201', 'transaction_id' => 'mid-cart-stale', 'qr_string' => '000201010212',
            ], 201),
        ]);

        $this->actingAs($customer)->post(route('checkout.store'), [
            'shipping_name' => $customer->name, 'shipping_phone' => $customer->phone,
            'shipping_address' => $customer->address, 'shipping_city' => $customer->city,
            'shipping_province' => $customer->province, 'shipping_postal_code' => $customer->postal_code,
            'shipping_courier' => 'jne', 'shipping_service' => 'reg', 'payment_method' => 'qris',
        ])->assertSessionHas('error');

        $this->assertSame(2, $item->refresh()->quantity);
        $this->assertSame(10, $product->refresh()->stock);
        $this->assertDatabaseCount('orders', 0);
        Http::assertNotSent(fn ($request) => str_ends_with($request->url(), '/v2/charge'));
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

        Http::preventStrayRequests();
        Http::fake([
            'https://api.biteship.com/v1/orders' => Http::response([
                'success' => true,
                'id' => 'booking-area',
                'status' => 'confirmed',
            ]),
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
                'expiry_time' => now()->addMinutes(20)->timezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
            ], 201),
        ]);

        $this->actingAs($customer)->postJson(route('checkout.rates'), [
            'destination_postal_code' => '40115',
            'destination_area_id' => 'IDNP9IDNC22IDND2071IDZ40115',
        ])->assertOk()->assertJsonPath('rates.0.price', 11000);

        $response = $this->post(route('checkout.store'), [
            'shipping_name' => 'Ayu Lestari',
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Braga No. 10',
            'shipping_city' => 'Bandung',
            'shipping_province' => 'Jawa Barat',
            'shipping_postal_code' => '40115',
            'shipping_area_id' => 'IDNP9IDNC22IDND2071IDZ40115',
            'expected_shipping_cost' => 11000,
            'shipping_courier' => 'sicepat',
            'shipping_service' => 'reg',
            'payment_method' => 'qris',
        ]);

        $response->assertRedirect();

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertSame(11000, $order->shipping_cost);
        $this->assertSame(86000, $order->total);
        Http::assertSentCount(2); // Reuse the cached quote, then send one charge.

        app(OrderPaymentService::class)->handleMidtransNotification($order, ['transaction_status' => 'settlement']);
        $shipment = app(OrderShipmentService::class)->bookWithBiteship($order->fresh());
        $this->assertSame('IDNP9IDNC22IDND2071IDZ40115', $shipment->destination_area_id);
        Http::assertSent(fn ($request) => $request->url() === 'https://api.biteship.com/v1/orders'
            && $request['destination_area_id'] === 'IDNP9IDNC22IDND2071IDZ40115'
            && $request['destination_postal_code'] === 40115);
    }

    public function test_overlapping_booking_requests_send_only_one_pickup_to_biteship(): void
    {
        $order = $this->createOrder($this->createUser(), $this->createProduct());
        $service = app(OrderShipmentService::class);
        $bookings = 0;
        Http::preventStrayRequests();
        Http::fake([
            'https://api.biteship.com/v1/orders' => function () use ($order, $service, &$bookings) {
                $id = ++$bookings;
                if ($id === 1) {
                    // The second request arrives before the first booking has an ID.
                    try {
                        $service->bookWithBiteship($order->fresh());
                    } catch (\RuntimeException $e) {
                        $this->assertStringContainsString('sedang diproses', $e->getMessage());
                    }
                }

                return Http::response(['success' => true, 'id' => 'booking-'.$id, 'status' => 'confirmed']);
            },
        ]);

        $service->bookWithBiteship($order);
        $this->assertSame(1, $bookings);
        $this->assertDatabaseCount('shipments', 1);
        $this->assertSame('booking-1', $order->fresh()->shipment->biteship_order_id);
    }

    public function test_booking_rechecks_order_status_if_cancelled_while_admin_was_waiting(): void
    {
        $order = $this->createOrder($this->createUser(), $this->createProduct());
        $order->fresh()->update(['status' => 'cancelled']);
        Http::preventStrayRequests();
        Http::fake(['https://api.biteship.com/v1/orders' => Http::response([
            'success' => true, 'id' => 'cancelled-booking', 'status' => 'confirmed',
        ])]);

        try {
            app(OrderShipmentService::class)->bookWithBiteship($order);
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('order_id', $e->errors());
        }

        $this->assertNull($order->fresh()->shipment);
        Http::assertNothingSent();
    }

    public function test_booking_records_its_reference_even_if_tracking_has_already_advanced(): void
    {
        $order = $this->createOrder($this->createUser(), $this->createProduct(), 'shipped');
        $service = app(OrderShipmentService::class);
        $original = $service->ensureShipmentForOrder($order, ['status' => 'picked_up']);
        Http::preventStrayRequests();
        Http::fake([
            'https://api.biteship.com/v1/orders' => Http::response([
                'success' => true, 'id' => 'booking-42', 'status' => 'confirmed',
                'courier' => ['waybill_id' => 'waybill-42'],
            ]),
        ]);

        $shipment = $service->bookWithBiteship($order);
        $this->assertSame('booking-42', $shipment->biteship_order_id);
        $this->assertSame('waybill-42', $shipment->tracking_number);
        $this->assertSame('picked_up', $shipment->status);
        $this->assertEquals($original->tracking_history, $shipment->tracking_history);
    }

    public function test_incomplete_booking_response_does_not_report_success(): void
    {
        $order = $this->createOrder($this->createUser(), $this->createProduct());
        $shipment = app(OrderShipmentService::class)->ensureShipmentForOrder($order);
        Http::preventStrayRequests();
        Http::fake([
            'https://api.biteship.com/v1/orders' => Http::response(['success' => true]),
        ]);

        $this->actingAs($this->createUser('admin'))
            ->post(route('admin.shipping.book-biteship', $shipment))
            ->assertSessionHas('error')->assertSessionMissing('success');
        $this->assertNull($shipment->fresh()->biteship_order_id);
        $this->assertEquals($shipment->tracking_history, $shipment->fresh()->tracking_history);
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

    public static function trackingUpdates(): array
    {
        return [
            'delayed transit' => ['delivered', 'delivered', 'inTransit', 'delivered'],
            'delayed pickup' => ['shipped', 'in_transit', 'picked', 'in_transit'],
            'order already delivered by admin' => ['delivered', 'pending', 'inTransit', 'in_transit'],
            'returned package' => ['shipped', 'returned', 'confirmed', 'returned'],
            'completed order' => ['completed', 'delivered', 'delivered', 'delivered'],
            'refunded order' => ['refunded', 'in_transit', 'delivered', 'delivered'],
            'cancelled order' => ['cancelled', 'pending', 'picked', 'picked_up'],
        ];
    }

    #[DataProvider('trackingUpdates')]
    public function test_tracking_refresh_preserves_progress_and_closed_orders(
        string $orderStatus, string $current, string $incoming, string $expected
    ): void {
        $customer = $this->createUser();
        $order = $this->createOrder($customer, $this->createProduct(), $orderStatus);
        $shipment = $order->shipment()->create([
            'courier_code' => 'jne',
            'biteship_tracking_id' => 'tracking-progress',
            'shipping_cost' => 11000,
            'status' => $current,
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'https://api.biteship.com/v1/trackings/tracking-progress' => Http::response([
                'success' => true, 'id' => 'tracking-progress', 'status' => $incoming,
            ]),
        ]);

        $this->actingAs($customer)->postJson(route('orders.refresh-tracking', $order))
            ->assertOk()
            ->assertJsonPath('shipment.status', $expected)
            ->assertJsonPath('order_status', $orderStatus);

        $this->assertSame($orderStatus, $order->refresh()->status);
        $this->assertSame($expected, $shipment->refresh()->status);
        if (in_array($incoming, ['inTransit', 'picked', 'confirmed'], true) && $expected === $current) {
            $this->assertEmpty($shipment->tracking_history);
        }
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
