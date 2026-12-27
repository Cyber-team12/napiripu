<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MidtransPaymentMethodsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.biteship.api_key' => 'biteship_test.fake_jwt_token',
            'services.biteship.base_url' => 'https://api.biteship.com/v1',
            'services.biteship.origin_postal_code' => 10220,
            'services.midtrans.server_key' => 'SB-Mid-server-test-key',
            'services.midtrans.is_production' => false,
        ]);
    }

    private function createCustomer(): User
    {
        return User::create([
            'name' => 'Siti Customer',
            'email' => uniqid('cust_').'@example.com',
            'password' => 'password123',
            'role' => 'customer',
            'phone' => '081234567890',
            'address' => 'Jl. Braga No. 10',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40115',
        ]);
    }

    private function createProduct(int $stock = 10): Product
    {
        $category = Category::first() ?? Category::create([
            'name' => 'Merch',
            'slug' => 'merch',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'SVT Keychain '.uniqid(),
            'slug' => 'svt-keychain-'.uniqid(),
            'price' => 75000,
            'stock' => $stock,
            'weight' => 250,
            'status' => 'active',
        ]);
    }

    public static function failedCharges(): array
    {
        return [
            'empty response' => ['qris', [], 200],
            'missing transaction reference' => ['bca_va', ['status_code' => '201'], 201],
            'declined without a transaction status' => ['bca_va', ['status_code' => '202', 'transaction_id' => 'tx-denied'], 200],
            'failed transaction' => ['qris', ['status_code' => '201', 'transaction_id' => 'tx-test', 'transaction_status' => 'failure'], 201],
            'gateway unavailable' => ['bca_va', ['status_code' => '503'], 503],
        ];
    }

    #[DataProvider('failedCharges')]
    public function test_failed_charge_keeps_cart_stock_and_promo_quota(string $method, array $body, int $status): void
    {
        config(['services.biteship.api_key' => '']);
        Http::preventStrayRequests();
        Http::fake(['https://api.sandbox.midtrans.com/v2/charge' => Http::response($body, $status)]);
        $customer = $this->createCustomer();
        $product = $this->createProduct(2);
        $cart = $customer->cart()->create();
        $cart->items()->create(['product_id' => $product->id, 'price' => 75000, 'quantity' => 2]);
        $promo = Promotion::create([
            'name' => 'Promo test', 'code' => 'SAVE', 'type' => 'fixed', 'value' => 5000, 'usage_limit' => 1,
        ]);

        $this->actingAs($customer)->post(route('checkout.store'), [
            'shipping_name' => $customer->name, 'shipping_phone' => $customer->phone,
            'shipping_address' => $customer->address, 'shipping_city' => $customer->city,
            'shipping_province' => $customer->province, 'shipping_postal_code' => $customer->postal_code,
            'shipping_courier' => 'jne', 'shipping_service' => 'reg',
            'payment_method' => $method, 'promo_code' => 'SAVE',
        ])->assertSessionHas('error')->assertSessionMissing('success');

        Http::assertSentCount(1);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseCount('payments', 0);
        $this->assertSame(2, $cart->items()->sole()->quantity);
        $this->assertSame(2, $product->refresh()->stock);
        $this->assertSame(0, $product->sold_count);
        $this->assertSame(0, $promo->refresh()->usage_count);
    }

    public function test_qris_supports_the_second_version_of_the_qr_image_action(): void
    {
        $url = 'https://api.sandbox.midtrans.com/v4/qris/example/qr-code';
        $this->assertSame($url, app(MidtransService::class)->extractQrCodeUrl([
            'actions' => [['name' => 'generate-qr-code-v2', 'method' => 'GET', 'url' => $url]],
        ]));
    }

    public function test_customer_can_checkout_with_bca_virtual_account_and_view_va_number(): void
    {
        $customer = $this->createCustomer();
        $product = $this->createProduct(10);

        $cart = Cart::create(['user_id' => $customer->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'price' => $product->price,
            'quantity' => 2,
        ]);

        $expiryAt = now()->addMinutes(20)->timezone('Asia/Jakarta')->format('Y-m-d H:i:s');

        Http::fake([
            'https://api.biteship.com/v1/rates/couriers' => Http::response([
                'success' => true,
                'pricing' => [[
                    'courier_code' => 'jne',
                    'courier_name' => 'JNE',
                    'courier_service_code' => 'reg',
                    'courier_service_name' => 'Reguler',
                    'duration' => '1 - 2 days',
                    'price' => 12000,
                ]],
            ]),
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'status_message' => 'Success, Bank Transfer transaction is created',
                'transaction_id' => 'mid-va-12345',
                'payment_type' => 'bank_transfer',
                'va_numbers' => [[
                    'bank' => 'bca',
                    'va_number' => '12345000999888',
                ]],
                'expiry_time' => $expiryAt,
            ], 201),
            'https://api.sandbox.midtrans.com/v2/*' => Http::response([
                'status_code' => '201',
                'transaction_status' => 'pending',
                'transaction_id' => 'mid-va-12345',
            ], 200),
        ]);

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'shipping_name' => 'Siti Customer',
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Braga No. 10',
            'shipping_city' => 'Bandung',
            'shipping_province' => 'Jawa Barat',
            'shipping_postal_code' => '40115',
            'shipping_courier' => 'jne',
            'shipping_service' => 'reg',
            'payment_method' => 'bca_va',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('orders.show', $order));

        Http::assertSent(function (HttpClientRequest $req) {
            if ($req->url() !== 'https://api.sandbox.midtrans.com/v2/charge') {
                return false;
            }
            $data = $req->data();

            return ($data['payment_type'] ?? null) === 'bank_transfer'
                && ($data['bank_transfer']['bank'] ?? null) === 'bca'
                && ($data['custom_expiry']['unit'] ?? null) === 'minute'
                && ($data['custom_expiry']['expiry_duration'] ?? null) === 20;
        });

        $payment = $order->payment;
        $this->assertNotNull($payment);
        $this->assertSame('bca_va', $payment->payment_method);
        $this->assertSame('midtrans_bca_va', $payment->payment_channel);
        $this->assertSame('mid-va-12345', $payment->transaction_id);
        $this->assertSame('pending', $payment->status);
        $this->assertSame(162000, $payment->amount);

        $this->actingAs($customer)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('bcaVaNumber', '12345000999888')
                ->where('qrCodeUrl', null)
            );
    }

    public function test_midtrans_webhook_confirms_bca_va_payment_and_creates_shipment(): void
    {
        $customer = $this->createCustomer();
        $product = $this->createProduct(10);

        $order = Order::create([
            'order_number' => 'NP-BCAVA001',
            'user_id' => $customer->id,
            'status' => 'pending',
            'subtotal' => 75000,
            'discount_amount' => 0,
            'shipping_cost' => 12000,
            'total' => 87000,
            'shipping_name' => $customer->name,
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Braga No. 10',
            'shipping_city' => 'Bandung',
            'shipping_province' => 'Jawa Barat',
            'shipping_postal_code' => '40115',
            'shipping_courier' => 'jne',
            'shipping_service' => 'reg',
        ]);

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'bca_va',
            'payment_channel' => 'midtrans_bca_va',
            'transaction_id' => 'mid-va-webhook-1',
            'status' => 'pending',
            'amount' => 87000,
            'expired_at' => now()->addMinutes(20),
        ]);

        $grossAmount = '87000.00';
        $statusCode = '200';
        $serverKey = 'SB-Mid-server-test-key';
        $signatureKey = hash('sha512', $order->order_number.$statusCode.$grossAmount.$serverKey);

        $this->postJson(route('midtrans.webhook'), [
            'order_id' => $order->order_number,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $signatureKey,
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
            'transaction_id' => 'mid-va-webhook-1',
        ])->assertOk()->assertJsonPath('success', true);

        $order->refresh();
        $this->assertSame('confirmed', $order->status);
        $this->assertSame('paid', $order->payment->status);
        $this->assertNotNull($order->shipment);
        $this->assertStringContainsString(
            'BCA Virtual Account',
            $order->shipment->tracking_history[0]['note'] ?? ''
        );
    }

    public function test_expired_bca_va_order_is_cancelled_and_stock_restored(): void
    {
        $customer = $this->createCustomer();
        $product = $this->createProduct(5);
        $product->update(['sold_count' => 2]);

        $order = Order::create([
            'order_number' => 'NP-BCAVAEXP',
            'user_id' => $customer->id,
            'status' => 'pending',
            'subtotal' => 150000,
            'discount_amount' => 0,
            'shipping_cost' => 12000,
            'total' => 162000,
            'shipping_name' => $customer->name,
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Braga No. 10',
            'shipping_city' => 'Bandung',
            'shipping_province' => 'Jawa Barat',
            'shipping_postal_code' => '40115',
            'shipping_courier' => 'jne',
            'shipping_service' => 'reg',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => $product->price,
            'quantity' => 2,
            'subtotal' => 150000,
        ]);

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'bca_va',
            'payment_channel' => 'midtrans_bca_va',
            'transaction_id' => 'mid-va-exp-1',
            'status' => 'pending',
            'amount' => 162000,
            'expired_at' => now()->subMinute(),
        ]);

        $this->actingAs($customer)->get(route('orders.show', $order))->assertOk();

        $order->refresh();
        $product->refresh();
        $this->assertSame('cancelled', $order->status);
        $this->assertSame('expired', $order->payment->status);
        $this->assertSame(7, $product->stock);
        $this->assertSame(0, $product->sold_count);
    }

    public function test_customer_can_check_live_bca_va_payment_status(): void
    {
        $customer = $this->createCustomer();
        $order = Order::create([
            'order_number' => 'NP-BCAVACHK',
            'user_id' => $customer->id,
            'status' => 'pending',
            'subtotal' => 75000,
            'discount_amount' => 0,
            'shipping_cost' => 12000,
            'total' => 87000,
            'shipping_name' => $customer->name,
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Braga No. 10',
            'shipping_city' => 'Bandung',
            'shipping_province' => 'Jawa Barat',
            'shipping_postal_code' => '40115',
            'shipping_courier' => 'jne',
            'shipping_service' => 'reg',
        ]);

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'bca_va',
            'payment_channel' => 'midtrans_bca_va',
            'transaction_id' => 'mid-va-chk-1',
            'status' => 'pending',
            'amount' => 87000,
            'expired_at' => now()->addMinutes(19),
        ]);

        Http::preventStrayRequests();
        Http::fakeSequence('https://api.sandbox.midtrans.com/v2/NP-BCAVACHK/status')
            ->push(['status_code' => '404', 'status_message' => 'Transaction not found'])
            ->push([
                'status_code' => '200',
                'transaction_status' => 'settlement',
                'transaction_id' => 'mid-va-chk-1',
                'payment_type' => 'bank_transfer',
            ]);

        $this->actingAs($customer)->postJson(route('orders.check-payment', $order))
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonPath('payment_status', 'pending');
        $this->assertNull($order->fresh()->shipment);

        $this->actingAs($customer)
            ->postJson(route('orders.check-payment', $order))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('order_status', 'confirmed')
            ->assertJsonPath('payment_status', 'paid');
    }
}
