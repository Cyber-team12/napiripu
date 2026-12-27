<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_password_change_returns_to_settings_and_persists(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->from(route('admin.settings.index'))
            ->put(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'admin-new-password',
                'password_confirmation' => 'admin-new-password',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirectToRoute('admin.settings.index')
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('admin-new-password', $admin->fresh()->password));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_sees_the_same_fallback_couriers_and_rates_as_checkout(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create();
        $product = Category::create(['name' => 'Art', 'slug' => 'art'])->products()->create([
            'name' => 'Print',
            'slug' => 'print',
            'price' => 20000,
            'stock' => 1,
        ]);
        $customer->cart()->create()->items()->create([
            'product_id' => $product->id, 'quantity' => 1, 'price' => $product->price,
        ]);

        $settings = $this->actingAs($admin)->get(route('admin.settings.index'))->assertOk();
        $couriers = $settings->inertiaProps('fallbackCouriers');
        $this->assertSame([
            'jne-reg' => 15000, 'jnt-ez' => 12000, 'sicepat-reg' => 13000, 'anteraja-reg' => 11000,
        ], collect($couriers)->pluck('price', 'key')->all());

        $this->actingAs($customer)->get(route('checkout.index'))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('fallbackCouriers', $couriers)
        );
    }
}
