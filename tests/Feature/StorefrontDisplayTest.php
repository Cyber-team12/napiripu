<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Promotion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class StorefrontDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_page_reports_a_running_application(): void
    {
        $this->get('/up')->assertOk()->assertSeeText('Application up');
    }

    public function test_storefront_refreshes_time_limited_offers_even_with_a_cached_catalog(): void
    {
        $this->freezeSecond();
        $category = Category::create(['name' => 'Pin', 'slug' => 'pin']);
        $category->products()->create([
            'name' => 'Bulan', 'slug' => 'bulan', 'price' => 45000, 'stock' => 7,
            'is_flash_sale' => true, 'flash_sale_ends_at' => now()->addMinute(),
        ]);
        $fields = ['type' => 'percentage', 'value' => 10, 'is_active' => true];
        Promotion::create([...$fields, 'name' => 'Pagi', 'code' => 'PAGI', 'ends_at' => now()->addMinute()]);
        Promotion::create([...$fields, 'name' => 'Habis', 'code' => 'HABIS', 'usage_limit' => 1, 'usage_count' => 1]);
        Promotion::create([...$fields, 'name' => 'Siang', 'code' => 'SIANG', 'starts_at' => now()->addMinutes(2)]);

        $this->get(route('home'))->assertInertia(fn (AssertableInertia $page) => $page
            ->has('flashSaleProducts', 1)->where('activePromo.name', 'Pagi')
            ->where('dropDate', now()->addMinute()->toJSON())
        );
        $this->travel(90)->seconds();
        $this->get(route('home'))->assertInertia(fn (AssertableInertia $page) => $page
            ->has('allProducts', 1)->has('flashSaleProducts', 0)->where('activePromo', null)
            ->where('dropDate', null)
        );
        $this->travel(30)->seconds();
        $this->get(route('home'))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('activePromo.name', 'Siang')->missing('activePromo.code')
        );
    }

    public function test_bundle_links_only_to_the_matching_product_at_the_advertised_price(): void
    {
        $category = Category::create(['name' => 'BabyTEEN', 'slug' => 'babyteen']);
        $category->products()->create([
            'sku' => 'NP-0002',
            'name' => 'Bundle Set Merchandise BabyTEEN',
            'slug' => 'other-bundle',
            'price' => 178000,
            'stock' => 10,
        ]);
        $starter = $category->products()->create([
            'sku' => 'NP-0006',
            'name' => 'BabyTEEN Starter Pack Bundle',
            'slug' => 'starter-pack',
            'price' => 205000,
            'sale_price' => 155000,
            'stock' => 2,
        ]);

        $this->get(route('home'))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('bundles.0.product_id', $starter->id)
            ->where('bundles.0.price', $starter->sale_price)
            ->where('bundles.1.product_id', null)
            ->where('bundles.2.product_id', null)
        );
    }

    public function test_bundle_with_a_different_catalog_price_cannot_be_added_directly(): void
    {
        $category = Category::create(['name' => 'BabyTEEN', 'slug' => 'babyteen']);
        $category->products()->create([
            'sku' => 'NP-0006',
            'name' => 'BabyTEEN Starter Pack Bundle',
            'slug' => 'starter-pack',
            'price' => 205000,
            'stock' => 2,
        ]);

        $this->get(route('home'))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('bundles.0.product_id', null)
        );
    }
}
