<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class AdminStoreManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake();
        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_product_edits_keep_the_original_link_when_the_name_is_unchanged(): void
    {
        $disk = Storage::fake('public');
        $category = Category::create(['name' => 'Merch', 'slug' => 'merch']);
        $fields = [
            'name' => 'Pin Bintang',
            'category_id' => $category->id,
            'price' => 25000,
            'stock' => 12,
            'status' => 'active',
        ];

        $this->post(route('admin.products.store'), [
            ...$fields,
            'weight' => '150g',
            'sale_price' => 21000,
            'variant' => 'Biru',
            'image' => UploadedFile::fake()->image('pin.png'),
        ])->assertRedirect()->assertSessionHas('success');

        $product = Product::sole();
        $originalLink = route('products.show', $product->slug);
        $originalFile = $product->thumbnail;
        $disk->assertExists($originalFile);

        $this->put(route('admin.products.update', $product), [...$fields, 'status' => 'inactive'])
            ->assertRedirect()->assertSessionHas('success');

        $this->get(route('admin.products.index', ['search' => $product->sku, 'status' => 'inactive']))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Products')
                ->has('products.data', 1)
                ->where('products.data.0.id', $product->id)
                ->where('products.data.0.category.name', $category->name)
                ->where('products.data.0.status', 'inactive')
                ->where('products.data.0.weight', 150)
                ->where('products.data.0.sale_price', 21000)
                ->where('products.data.0.variants.0', 'Biru')
            );

        $this->post(route('admin.products.update', $product), [
            ...$fields,
            '_method' => 'put',
            'image' => UploadedFile::fake()->image('pin-baru.png'),
        ])->assertRedirect()->assertSessionHas('success');
        $disk->assertMissing($originalFile);
        $disk->assertExists($product->refresh()->thumbnail);

        $this->get($originalLink)->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Customer/ProductDetail')
            ->where('product.id', $product->id)
        );
    }

    public function test_product_edits_preserve_variants_that_a_single_field_cannot_represent(): void
    {
        $category = Category::create(['name' => 'Merch', 'slug' => 'merch']);
        $fields = [
            'name' => 'Pin Bulan', 'category_id' => $category->id,
            'price' => 30000, 'stock' => 5, 'status' => 'active',
        ];
        $product = Product::create([...$fields, 'slug' => 'pin-bulan']);

        foreach ([
            [['Biru', 'Hijau'], 'Biru'],
            [['warna' => ['Biru', 'Hijau']], ''],
            [[['name' => 'Biru', 'stock' => 3]], ['name' => 'Biru', 'stock' => 3]],
            ['["Biru","Hijau"]', 'Biru'],
            ['Biru / Hijau', ''],
        ] as [$variants, $legacyInput]) {
            $product->update(['variants' => $variants, 'price' => 30000]);
            $original = $product->refresh()->getRawOriginal('variants');
            $url = route('admin.products.update', $product);

            $this->put($url, [...$fields, 'price' => 31000])->assertSessionHasNoErrors();
            $this->assertSame(31000, $product->refresh()->price);
            $this->assertSame($original, $product->getRawOriginal('variants'));

            $this->post($url, [
                ...$fields, '_method' => 'put', 'price' => 32000, 'variant' => $legacyInput,
            ])->assertRedirect()->assertSessionHasNoErrors();

            $this->assertSame(32000, $product->refresh()->price);
            $this->assertSame($original, $product->getRawOriginal('variants'));
        }
    }

    public function test_admin_can_add_replace_and_clear_a_single_variant(): void
    {
        $category = Category::create(['name' => 'Merch', 'slug' => 'merch']);
        $fields = [
            'name' => 'Pin Bulan', 'category_id' => $category->id,
            'price' => 30000, 'stock' => 5, 'status' => 'active',
        ];
        $product = Product::create([...$fields, 'slug' => 'pin-bulan']);
        $url = route('admin.products.update', $product);

        foreach (['Biru' => ['Biru'], 'Hijau' => ['Hijau'], '' => null] as $variant => $expected) {
            $this->put($url, [...$fields, 'variant' => $variant])->assertSessionHasNoErrors();
            $this->assertSame($expected, $product->refresh()->variants);
        }
    }

    public function test_manual_stock_history_keeps_notes_even_after_the_product_is_deleted(): void
    {
        $this->freezeTime();
        $category = Category::create(['name' => 'Merch', 'slug' => 'merch']);
        $product = $category->products()->create([
            'name' => 'Pin Bulan', 'slug' => 'pin-bulan', 'price' => 30000, 'stock' => 0,
        ]);
        $url = route('admin.inventory.adjust', $product);
        $this->patch($url, ['type' => 'in', 'quantity' => 7, 'note' => 'Restok'])
            ->assertRedirect()->assertSessionHas('success');
        $this->assertSame(7, $product->refresh()->stock);

        $this->patch($url, ['type' => 'out', 'quantity' => 4, 'note' => 'Sampel'])
            ->assertRedirect()->assertSessionHas('success');
        $this->patch($url, ['type' => 'out', 'quantity' => 4, 'note' => 'Sampel tambahan'])
            ->assertRedirect()->assertSessionHasErrors('quantity');
        $this->assertSame(3, $product->refresh()->stock);

        $this->get(route('admin.inventory.index'))->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Inventory')
                ->where('stats.total_stock', 3)
                ->where('stats.low_stock', 1)
                ->where('stats.out_of_stock', 0)
                ->where('products.data.0.stock', 3)
                ->has('inventoryLog.data', 2)
                ->where('inventoryLog.data.0.type', 'out')
                ->where('inventoryLog.data.0.qty', 4)
                ->where('inventoryLog.data.0.note', 'Sampel')
                ->where('inventoryLog.data.1.type', 'in')
                ->where('inventoryLog.data.1.qty', 7)
                ->where('inventoryLog.data.1.note', 'Restok')
            );

        $this->delete(route('admin.products.destroy', $product))
            ->assertRedirect()->assertSessionHas('success');
        $this->assertModelMissing($product);

        $this->get(route('admin.inventory.index'))->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('stats.total_sku', 0)
                ->has('inventoryLog.data', 2)
                ->where('inventoryLog.data.0.product_name', $product->name)
            );
    }

    public function test_promotion_list_includes_inactive_codes_but_only_counts_enabled_ones(): void
    {
        foreach (['LIBUR' => true, 'WEEKEND' => false] as $code => $active) {
            Promotion::create([
                'name' => $code, 'code' => $code, 'type' => 'percentage', 'value' => 10, 'is_active' => $active,
            ]);
        }

        $this->get(route('admin.promotions.index'))->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Promotions')
                ->has('promotions.data', 2)
                ->where('activeCount', 1)
            );
    }

    public function test_store_profile_changes_are_visible_after_reloading_settings(): void
    {
        $url = route('admin.settings.index');
        $this->get($url)->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Admin/Settings')
            ->where('settings.store_name', config('app.name'))
        );

        $profile = [
            'store_name' => 'Toko Bintang',
            'store_email' => 'toko@example.com',
            'store_phone' => '+62 812 3456 1234',
            'store_address' => 'Bandung, Indonesia',
        ];
        $this->from($url)->post(route('admin.settings.update'), $profile)
            ->assertRedirect($url)->assertSessionHas('success');

        $this->get($url)->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Admin/Settings')
            ->where('settings.store_name', $profile['store_name'])
            ->where('settings.store_email', $profile['store_email'])
            ->where('settings.store_phone', $profile['store_phone'])
            ->where('settings.store_address', $profile['store_address'])
            ->has('settings.shipping_policy')
            ->has('settings.return_policy')
        );
        $this->assertDatabaseHas('store_settings', $profile);

        $this->post(route('admin.settings.update'), [...$profile, 'store_email' => 'incomplete'])
            ->assertSessionHasErrors('store_email');
        $this->assertDatabaseHas('store_settings', $profile);

        $this->post(route('admin.settings.update'), [...$profile, 'store_name' => 'Toko Bulan'])
            ->assertRedirect($url)->assertSessionHas('success');
        $this->assertDatabaseCount('store_settings', 1);
        $this->assertDatabaseHas('store_settings', [...$profile, 'store_name' => 'Toko Bulan']);
    }
}
