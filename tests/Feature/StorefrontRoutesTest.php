<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class StorefrontRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_link_opens_the_catalog_with_category_and_search_filters(): void
    {
        $category = $this->createCategory();

        $this->get(route('products.index', ['category' => $category->slug, 'search' => 'Blue sky']))
            ->assertRedirect(route('home', ['category' => $category->name, 'search' => 'Blue sky']).'#catalog');
    }

    public function test_cart_quantity_change_updates_cart_count_and_checkout_weight(): void
    {
        Http::preventStrayRequests();
        $customer = User::factory()->create();
        $item = $this->addSaleItem($customer);

        $this->from(route('cart.index'))
            ->patch(route('cart.update', $item), ['quantity' => 3])
            ->assertRedirectToRoute('cart.index')
            ->assertSessionHasNoErrors();
        $this->assertSame(3, $item->fresh()->quantity);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Customer/Cart')
                ->where('cartCount', 3)
                ->has('cart.items', 1)
                ->where('cart.items.0.id', $item->id)
                ->where('cart.items.0.price', 45000)
                ->where('cart.items.0.quantity', 3)
            );

        $this->get(route('checkout.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Customer/Checkout')
                ->where('user.id', $customer->id)
                ->where('cart.items.0.product.id', $item->product_id)
                ->where('cart.items.0.price', 45000)
                ->where('cart.items.0.quantity', 3)
                ->where('totalWeight', 900)
            );
    }

    public function test_removing_the_last_item_empties_the_cart_and_returns_checkout_to_it(): void
    {
        Http::preventStrayRequests();
        $item = $this->addSaleItem(User::factory()->create());

        $this->from(route('cart.index'))
            ->delete(route('cart.remove', $item))
            ->assertRedirectToRoute('cart.index')
            ->assertSessionHasNoErrors();
        $this->assertModelMissing($item);

        $this->get(route('checkout.index'))
            ->assertRedirectToRoute('cart.index')
            ->assertSessionHas('error');

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Customer/Cart')
                ->where('cartCount', 0)
                ->has('cart.items', 0)
            );
    }

    public function test_inactive_cart_items_can_be_removed_but_not_updated_or_ordered(): void
    {
        Http::fake();
        $customer = User::factory()->create();
        $item = $this->addSaleItem($customer);
        $item->product->update(['status' => 'inactive']);

        $this->patch(route('cart.update', $item), ['quantity' => 3])->assertSessionHasErrors('quantity');
        $this->get(route('checkout.index'))->assertRedirectToRoute('cart.index')->assertSessionHas('error');
        $this->post(route('checkout.store'), $this->checkoutData($customer))
            ->assertSessionHas('error', fn (string $error) => str_contains($error, 'Blue sky'));

        $this->assertSame(2, $item->fresh()->quantity);
        $this->assertSame(10, $item->product->refresh()->stock);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('payments', 0);
        Http::assertNothingSent();
        $this->delete(route('cart.remove', $item))->assertSessionHas('success');
        $this->assertModelMissing($item);
    }

    public function test_checkout_rechecks_active_status_after_loading_the_shipping_quote(): void
    {
        config(['services.biteship.api_key' => 'test', 'services.biteship.origin_postal_code' => 10220]);
        $customer = User::factory()->create();
        $item = $this->addSaleItem($customer);
        Http::fake(function () use ($item) {
            $item->product->update(['status' => 'draft']);

            return Http::response(['success' => true, 'pricing' => []]);
        });

        $this->post(route('checkout.store'), $this->checkoutData($customer))
            ->assertSessionHas('error', fn (string $error) => str_contains($error, 'Blue sky'));
        Http::assertSentCount(1);
        $this->assertDatabaseCount('orders', 0);
        $this->assertModelExists($item);
        $this->assertSame(10, $item->product->refresh()->stock);
    }

    public function test_checkout_previews_available_discounts_and_keeps_promo_usage_for_payment(): void
    {
        config(['services.biteship.api_key' => '', 'services.midtrans.server_key' => 'test']);
        Http::fake(['*/v2/charge' => Http::response(['transaction_id' => 'promo-test'], 201)]);
        $customer = User::factory()->create();
        $this->addSaleItem($customer);
        $fields = ['name' => 'Diskon', 'type' => 'percentage', 'value' => 20, 'is_active' => true];
        $promo = Promotion::create([...$fields, 'code' => 'HEMAT', 'max_discount' => 15000, 'per_user_limit' => 1]);
        Promotion::create([...$fields, 'code' => 'KIRIM', 'type' => 'free_shipping', 'value' => 10000]);
        Promotion::create([...$fields, 'code' => 'MINIMUM', 'min_purchase' => 100000]);
        Promotion::create([...$fields, 'code' => 'HABIS', 'usage_limit' => 1, 'usage_count' => 1]);
        Promotion::create([...$fields, 'code' => 'LAMA', 'ends_at' => now()->subMinute()]);

        $this->get(route('checkout.index'))->assertInertia(fn (AssertableInertia $page) => $page
            ->has('promoDiscounts', 2)
            ->where('promoDiscounts.0.code', 'HEMAT')
            ->where('promoDiscounts.0.discount', 15000)
            ->where('promoDiscounts.1.code', 'KIRIM')
            ->where('promoDiscounts.1.shipping_limit', 10000)
        );
        $this->assertSame(0, $promo->fresh()->usage_count);
        Http::assertNothingSent();

        $this->post(route('checkout.store'), [
            ...$this->checkoutData($customer), 'promo_code' => ' hemat ', 'expected_total' => 90000,
        ])->assertSessionHas('success');
        $order = $customer->orders()->sole();
        $this->assertSame(90000, $order->payment->amount);
        $this->assertSame(1, $promo->fresh()->usage_count);
        $this->get(route('profile.index'))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('activePromotions', fn ($offers) => $offers->pluck('code')->all() === ['MINIMUM', 'KIRIM'])
        );
        $this->post(route('cart.add'), ['product_id' => $order->items->first()->product_id, 'quantity' => 2]);
        $this->get(route('checkout.index'))->assertInertia(fn (AssertableInertia $page) => $page
            ->has('promoDiscounts', 1)->where('promoDiscounts.0.code', 'KIRIM')
        );
    }

    public function test_checkout_rechecks_the_displayed_total_before_creating_a_payment(): void
    {
        Http::fake();
        config(['services.biteship.api_key' => '']);
        $customer = User::factory()->create();
        $item = $this->addSaleItem($customer);
        $promo = Promotion::create([
            'name' => 'Potongan', 'code' => 'HEMAT', 'type' => 'fixed', 'value' => 15000, 'is_active' => true,
        ]);
        $this->post(route('checkout.store'), [
            ...$this->checkoutData($customer), 'promo_code' => 'HEMAT', 'expected_total' => 80000,
        ])->assertSessionHas('error', fn (string $error) => str_contains($error, 'Total'));

        Http::assertNothingSent();
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(0, $promo->refresh()->usage_count);
        $this->assertSame(10, $item->product->stock);
        $this->assertModelExists($item);
    }

    public function test_cart_and_checkout_charge_the_recorded_unit_price_after_a_sale_ends(): void
    {
        config([
            'services.biteship.api_key' => '',
            'services.midtrans.server_key' => 'test',
            'services.midtrans.is_production' => false,
        ]);
        $chargeUrl = 'https://api.sandbox.midtrans.com/v2/charge';
        Http::preventStrayRequests();
        Http::fake([$chargeUrl => Http::response(['transaction_id' => 'sale-test'], 201)]);

        $customer = User::factory()->create();
        $item = $this->addSaleItem($customer);
        $item->product->update(['sale_price' => null]);

        $this->assertSame(45000, $item->price);
        $this->assertSame(90000, $item->subtotal);
        $this->assertSame(90000, $item->cart->totalPrice());

        $response = $this->post(route('checkout.store'), $this->checkoutData($customer));

        $response->assertSessionHasNoErrors()->assertSessionHas('success');
        $order = $customer->orders()->sole();
        $response->assertRedirectToRoute('orders.show', $order);
        $this->assertSame(90000, $order->subtotal);
        $this->assertSame(105000, $order->payment->amount);
        Http::assertSent(fn (Request $request) => $request->url() === $chargeUrl
            && $request['item_details'][0]['price'] === 45000
            && $request['item_details'][0]['quantity'] === 2
            && $request['transaction_details']['gross_amount'] === 105000
        );
    }

    private function checkoutData(User $customer): array
    {
        return [
            'shipping_name' => $customer->name,
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Melati No. 17',
            'shipping_city' => 'Bandung',
            'shipping_province' => 'Jawa Barat',
            'shipping_postal_code' => '40132',
            'shipping_courier' => 'jne',
            'shipping_service' => 'reg',
            'expected_shipping_cost' => 15000,
            'payment_method' => 'qris',
        ];
    }

    private function createCategory(): Category
    {
        return Category::create(['name' => 'Art Print', 'slug' => 'art-print']);
    }

    private function addSaleItem(User $customer): CartItem
    {
        $product = $this->createCategory()->products()->create([
            'name' => 'Blue sky',
            'slug' => 'blue-sky',
            'price' => 55000,
            'sale_price' => 45000,
            'stock' => 10,
            'weight' => 300,
        ]);

        $this->actingAs($customer)->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        return $customer->cart->items()->sole();
    }
}
