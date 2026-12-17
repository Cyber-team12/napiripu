<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use App\Support\SafeCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class RedisCacheAndCartTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'customer'): User
    {
        return User::create([
            'name' => $role === 'admin' ? 'Admin Tester' : 'Customer Tester',
            'email' => uniqid($role . '_') . '@example.com',
            'password' => 'secret1234',
            'role' => $role,
            'phone' => '081234567890',
            'address' => 'Jl. Braga No. 10',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40115',
        ]);
    }

    private function createCategory(): Category
    {
        return Category::first() ?? Category::create([
            'name' => 'Merchandise',
            'slug' => 'merchandise-' . uniqid(),
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    private function createProduct(Category $category, string $name = 'SVT Acrylic Keychain', int $weight = 250): Product
    {
        return Product::create([
            'category_id' => $category->id,
            'name' => $name,
            'slug' => 'product-' . uniqid(),
            'price' => 55000,
            'stock' => 15,
            'weight' => $weight,
            'status' => 'active',
        ]);
    }

    public function test_cart_add_item_flashes_product_notification_and_updates_shared_cart_count(): void
    {
        $customer = $this->createUser('customer');
        $category = $this->createCategory();
        $product = $this->createProduct($category, 'BTS TinyTAN Keychain');

        $response = $this->actingAs($customer)->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', fn (string $message) =>
            str_contains($message, 'BTS TinyTAN Keychain')
            && str_contains($message, '(2x)')
            && str_contains($message, 'keranjang')
        );

        $this->actingAs($customer)
            ->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->where('cartCount', 2));

        $this->actingAs($customer)->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertRedirect();

        $this->actingAs($customer)
            ->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->where('cartCount', 3));
    }

    public function test_home_storefront_and_admin_dashboard_cache_and_invalidate_on_mutations(): void
    {
        Cache::flush();

        $admin = $this->createUser('admin');
        $category = $this->createCategory();
        $this->createProduct($category, 'Initial Photocard Pack');

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->has('allProducts', 1));

        $this->assertTrue(Cache::has(SafeCache::KEY_STOREFRONT));

        // Direct model creation without admin controller keeps cached count at 1.
        $this->createProduct($category, 'Direct Bypass Product');

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->has('allProducts', 1));

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('stats.total_revenue', 0)
                ->where('stats.total_orders', 0)
                ->where('stats.pending_orders', 0)
                ->where('weeklySales.0.amount', 0)
            );
        $this->assertTrue(Cache::has(SafeCache::KEY_DASHBOARD));

        // Admin product creation clears both storefront and admin summary caches.
        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Admin Created Lightstick',
            'category_id' => $category->id,
            'price' => 120000,
            'stock' => 10,
            'weight' => '300',
            'status' => 'active',
        ])->assertRedirect();

        $this->assertFalse(Cache::has(SafeCache::KEY_STOREFRONT));
        $this->assertFalse(Cache::has(SafeCache::KEY_DASHBOARD));

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->has('allProducts', 3));

        $promotion = Promotion::forceCreate([
            'name' => 'Promo Weekend',
            'code' => 'WEEKEND10',
            'type' => 'percentage',
            'value' => 10,
            'is_active' => true,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
        ]);

        $this->actingAs($admin)->put(route('admin.promotions.update', $promotion), [
            'toggle_active' => 1,
        ])->assertRedirect();

        $this->assertFalse(Cache::has(SafeCache::KEY_STOREFRONT));
    }

    public function test_biteship_areas_and_rates_cache_hits_avoid_duplicate_api_calls(): void
    {
        Cache::flush();

        config([
            'services.biteship.api_key' => 'biteship_test.fake_jwt_token',
            'services.biteship.base_url' => 'https://api.biteship.com/v1',
            'services.biteship.origin_postal_code' => 10220,
        ]);

        $customer = $this->createUser('customer');
        $category = $this->createCategory();
        $product = $this->createProduct($category, 'Album Sleeve Set', 400);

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
                'pricing' => [[
                    'courier_code' => 'sicepat',
                    'courier_name' => 'SiCepat',
                    'courier_service_code' => 'reg',
                    'courier_service_name' => 'Reguler',
                    'duration' => '2 - 3 days',
                    'shipment_duration_range' => '2 - 3',
                    'price' => 11000,
                ]],
            ]),
        ]);

        $this->actingAs($customer)
            ->getJson(route('checkout.areas', ['q' => 'Bandung']))
            ->assertOk()
            ->assertJsonPath('areas.0.id', 'IDNP9IDNC22IDND2071IDZ40111');

        $this->actingAs($customer)
            ->getJson(route('checkout.areas', ['q' => 'Bandung']))
            ->assertOk()
            ->assertJsonPath('areas.0.id', 'IDNP9IDNC22IDND2071IDZ40111');

        Http::assertSentCount(1);

        $this->actingAs($customer)
            ->postJson(route('checkout.rates'), ['destination_postal_code' => '40115'])
            ->assertOk()
            ->assertJsonPath('rates.0.courier_code', 'sicepat');

        $this->actingAs($customer)
            ->postJson(route('checkout.rates'), ['destination_postal_code' => '40115'])
            ->assertOk()
            ->assertJsonPath('rates.0.courier_code', 'sicepat');

        Http::assertSentCount(2);
    }

    public function test_safe_cache_falls_back_gracefully_without_hiding_resolver_exceptions(): void
    {
        Cache::shouldReceive('has')
            ->once()
            ->with('resilience:key')
            ->andThrow(new \RuntimeException('Redis connection refused'));

        $calls = 0;
        $result = SafeCache::remember('resilience:key', 60, function () use (&$calls) {
            $calls++;
            return 'fallback-ok';
        });

        $this->assertSame('fallback-ok', $result);
        $this->assertSame(1, $calls);

        Cache::shouldReceive('has')
            ->once()
            ->with('resilience:error')
            ->andReturn(false);

        $this->expectException(\InvalidArgumentException::class);

        SafeCache::remember('resilience:error', 60, function () {
            throw new \InvalidArgumentException('Resolver domain error');
        });
    }
}
