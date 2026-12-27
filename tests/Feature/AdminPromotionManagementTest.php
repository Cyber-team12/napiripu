<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminPromotionManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'customer'): User
    {
        return User::create([
            'name' => $role === 'admin' ? 'Admin NAPIRIPU' : 'Customer Promo',
            'email' => uniqid($role.'_').'@example.com',
            'password' => 'secret1234',
            'role' => $role,
            'phone' => '081234567890',
            'address' => 'Jl. Braga No. 10',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40115',
        ]);
    }

    public function test_admin_can_create_percentage_fixed_and_free_shipping_promotions(): void
    {
        $admin = $this->createUser('admin');

        // Same-day percentage promo with lowercase code & omitted optional fields
        $this->actingAs($admin)->post(route('admin.promotions.store'), [
            'name' => 'Flash Sale 20%',
            'code' => ' carat20 ',
            'type' => 'percentage',
            'value' => 20,
            'max_discount' => 30000,
            'starts_at' => '2026-12-17',
            'ends_at' => '2026-12-17',
            'description' => 'Diskon satu hari',
        ])->assertRedirect();

        $this->assertDatabaseHas('promotions', [
            'name' => 'Flash Sale 20%',
            'code' => 'CARAT20',
            'type' => 'percentage',
            'value' => 20,
            'min_purchase' => 0,
            'max_discount' => 30000,
            'per_user_limit' => 1,
            'is_active' => true,
        ]);

        // Free shipping promo without explicit dates or value
        $this->actingAs($admin)->post(route('admin.promotions.store'), [
            'name' => 'Gratis Ongkir Nasional',
            'code' => 'ongkir0',
            'type' => 'free_shipping',
            'value' => 0,
            'min_purchase' => 100000,
        ])->assertRedirect();

        $this->assertDatabaseHas('promotions', [
            'code' => 'ONGKIR0',
            'type' => 'free_shipping',
            'value' => 0,
            'min_purchase' => 100000,
        ]);
    }

    public function test_admin_can_update_toggle_and_delete_promotion_and_rejects_duplicate_code(): void
    {
        $admin = $this->createUser('admin');

        $first = Promotion::create([
            'name' => 'Promo Pertama',
            'code' => 'FIRST10',
            'type' => 'fixed',
            'value' => 10000,
            'min_purchase' => 50000,
            'usage_limit' => 10,
            'per_user_limit' => 1,
            'is_active' => true,
        ]);

        $second = Promotion::create([
            'name' => 'Promo Kedua',
            'code' => 'SECOND20',
            'type' => 'percentage',
            'value' => 15,
            'min_purchase' => 0,
            'per_user_limit' => 1,
            'is_active' => true,
        ]);

        // Reject duplicate code (case-insensitive normalization)
        $this->actingAs($admin)->put(route('admin.promotions.update', $second), [
            'name' => 'Promo Duplikat',
            'code' => 'first10',
            'type' => 'percentage',
            'value' => 15,
        ])->assertSessionHasErrors('code');

        // Valid update
        $this->actingAs($admin)->put(route('admin.promotions.update', $first), [
            'name' => 'Promo Diperbarui',
            'code' => 'first15',
            'type' => 'fixed',
            'value' => 15000,
            'min_purchase' => 75000,
            'usage_limit' => 25,
            'per_user_limit' => 2,
            'is_active' => true,
        ])->assertRedirect();

        $first->refresh();
        $this->assertSame('Promo Diperbarui', $first->name);
        $this->assertSame('FIRST15', $first->code);
        $this->assertSame(15000, $first->value);
        $this->assertSame(75000, $first->min_purchase);
        $this->assertSame(25, $first->usage_limit);
        $this->assertSame(2, $first->per_user_limit);

        // Toggle active
        $this->actingAs($admin)->put(route('admin.promotions.update', $first), [
            'toggle_active' => true,
        ])->assertRedirect();
        $this->assertFalse($first->fresh()->is_active);

        // Delete
        $this->actingAs($admin)->delete(route('admin.promotions.destroy', $first))->assertRedirect();
        $this->assertDatabaseMissing('promotions', ['id' => $first->id]);
    }

    public static function checkoutPromotions(): array
    {
        return [
            'capped percentage' => [
                ['code' => 'HEMAT25', 'type' => 'percentage', 'value' => 20, 'max_discount' => 25000],
                false, 25000, 190000,
            ],
            'fixed discount' => [
                ['code' => 'HEMAT50', 'type' => 'fixed', 'value' => 50000],
                false, 50000, 165000,
            ],
            'full shipping discount' => [
                ['code' => 'GRATIS', 'type' => 'free_shipping', 'value' => 0],
                false, 15000, 200000,
            ],
            'capped shipping discount' => [
                ['code' => 'KIRIM', 'type' => 'free_shipping', 'value' => 13000],
                false, 13000, 202000,
            ],
            'bundle discount' => [
                ['code' => 'PAKET', 'type' => 'bundle', 'value' => 35000],
                false, 35000, 180000,
            ],
            'expired fixed discount' => [
                ['code' => 'EXPIRED50', 'type' => 'fixed', 'value' => 50000],
                true, 0, 215000,
            ],
        ];
    }

    #[DataProvider('checkoutPromotions')]
    public function test_checkout_applies_valid_promo_and_ignores_expired_promo(
        array $offer, bool $expired, int $discount, int $total
    ): void {
        Cache::flush();

        config([
            'services.biteship.api_key' => 'biteship_test.fake',
            'services.biteship.base_url' => 'https://api.biteship.com/v1',
            'services.biteship.origin_postal_code' => 10220,
            'services.midtrans.server_key' => 'SB-Mid-server-fake',
            'services.midtrans.is_production' => false,
        ]);

        $chargeUrl = 'https://api.sandbox.midtrans.com/v2/charge';
        Http::preventStrayRequests();
        Http::fake([
            'https://api.biteship.com/v1/rates/couriers' => Http::response([
                'success' => true,
                'pricing' => [[
                    'courier_code' => 'jne',
                    'courier_name' => 'JNE Express',
                    'courier_service_code' => 'reg',
                    'courier_service_name' => 'REG',
                    'duration' => '2 - 3 days',
                    'price' => 15000,
                ]],
            ]),
            $chargeUrl => Http::response([
                'status_code' => '201',
                'transaction_id' => 'mid-promo-1',
                'va_numbers' => [['bank' => 'bca', 'va_number' => '6001300011223344']],
                'expiry_time' => now()->addMinutes(20)->timezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
            ], 201),
        ]);

        $customer = $this->createUser('customer');
        $category = Category::create(['name' => 'BabyTEEN', 'slug' => 'babyteen', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Keychain Acrylic Promo Test',
            'slug' => 'keychain-promo-1',
            'price' => 100000,
            'stock' => 10,
            'weight' => 250,
            'status' => 'active',
        ]);

        $cart = Cart::create(['user_id' => $customer->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 100000,
        ]);

        $promo = Promotion::create([
            ...$offer,
            'name' => $offer['code'],
            'min_purchase' => 100000,
            'per_user_limit' => 1,
            'starts_at' => now()->subDays(5),
            'ends_at' => $expired ? now()->subDay() : now()->addDay(),
            'is_active' => true,
        ]);

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'shipping_name' => 'Customer Promo',
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Braga No. 10',
            'shipping_city' => 'Bandung',
            'shipping_province' => 'Jawa Barat',
            'shipping_postal_code' => '40115',
            'shipping_courier' => 'jne',
            'shipping_service' => 'reg',
            'payment_method' => 'bca_va',
            'promo_code' => strtolower($promo->code),
            'expected_total' => $total,
        ]);

        $response->assertSessionHasNoErrors()->assertSessionHas('success');
        $order = $customer->orders()->sole();
        $response->assertRedirectToRoute('orders.show', $order);
        $this->assertSame($expired ? null : $promo->id, $order->promotion_id);
        $this->assertSame($expired ? null : 1, $order->promotion_slot);
        $this->assertSame($expired ? 0 : 1, $promo->refresh()->usage_count);
        $this->assertSame(200000, $order->subtotal);
        $this->assertSame($discount, $order->discount_amount);
        $this->assertSame(15000, $order->shipping_cost);
        $this->assertSame($total, $order->total);
        $this->assertSame($total, $order->payment->amount);
        Http::assertSent(fn (Request $request) => $request->url() === $chargeUrl
            && $request['transaction_details']['order_id'] === $order->order_number
            && $request['transaction_details']['gross_amount'] === $total
        );
    }

    public function test_non_admin_and_guest_cannot_manage_promotions(): void
    {
        $customer = $this->createUser('customer');

        $this->get(route('admin.promotions.index'))->assertRedirect(route('login'));

        $this->actingAs($customer)
            ->post(route('admin.promotions.store'), [
                'name' => 'Illegal',
                'code' => 'NOPE',
                'type' => 'fixed',
                'value' => 5000,
            ])
            ->assertRedirect(route('home'));
    }
}
