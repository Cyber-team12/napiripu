<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class AnalyticsReportPdfTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'customer'): User
    {
        return User::create([
            'name' => $role === 'admin' ? 'Admin NAPIRIPU' : 'Pembeli Uji',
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

    private function createPaidFixtureOrder(
        User $customer,
        Product $product,
        int $qty,
        string $status,
        string $paymentMethod,
        int $discount = 0,
        int $shipping = 15000,
        ?string $createdAtUtc = null
    ): Order {
        $subtotal = ($product->sale_price ?: $product->price) * $qty;
        $total = max(0, $subtotal - $discount + $shipping);

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $customer->id,
            'status' => $status,
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'shipping_cost' => $shipping,
            'total' => $total,
            'shipping_name' => $customer->name,
            'shipping_phone' => $customer->phone,
            'shipping_address' => $customer->address,
            'shipping_city' => $customer->city,
            'shipping_province' => $customer->province,
            'shipping_postal_code' => $customer->postal_code,
            'shipping_courier' => 'sicepat',
            'shipping_service' => 'reg',
        ]);

        if ($createdAtUtc !== null) {
            DB::table('orders')->where('id', $order->id)->update([
                'created_at' => $createdAtUtc,
                'updated_at' => $createdAtUtc,
            ]);
            $order->refresh();
        }

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => $product->sale_price ?: $product->price,
            'quantity' => $qty,
            'subtotal' => $subtotal,
        ]);

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => $paymentMethod,
            'payment_channel' => $paymentMethod === 'bca_va' ? 'midtrans_bca_va' : 'midtrans_qris',
            'transaction_id' => 'tx-' . uniqid(),
            'status' => in_array($status, ['pending', 'cancelled', 'refunded'], true) ? 'pending' : 'paid',
            'amount' => $total,
            'paid_at' => in_array($status, ['pending', 'cancelled', 'refunded'], true) ? null : now(),
        ]);

        return $order;
    }

    public function test_admin_analytics_calculates_revenue_from_paid_orders_and_excludes_pending_and_cancelled(): void
    {
        Cache::flush();

        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');
        $catKeychain = Category::create(['name' => 'BabyTEEN', 'slug' => 'babyteen', 'is_active' => true]);
        $catCahol = Category::create(['name' => 'Cahol', 'slug' => 'cahol', 'is_active' => true]);

        $prodA = Product::create([
            'category_id' => $catKeychain->id,
            'name' => 'Keychain BabyTEEN',
            'slug' => 'keychain-babyteen-1',
            'price' => 50000,
            'stock' => 22,
            'sold_count' => 3,
            'status' => 'active',
        ]);
        $prodB = Product::create([
            'category_id' => $catCahol->id,
            'name' => 'Cahol Wonwoo',
            'slug' => 'cahol-wonwoo-2',
            'price' => 100000,
            'stock' => 23,
            'sold_count' => 2,
            'status' => 'active',
        ]);

        // Paid #1: 2 x 50k = 100k + 12k shipping = 112k (QRIS, confirmed)
        $this->createPaidFixtureOrder($customer, $prodA, 2, 'confirmed', 'qris', 0, 12000);
        // Paid #2: 1 x 100k = 100k - 10k discount + 15k shipping = 105k (BCA VA, completed)
        $this->createPaidFixtureOrder($customer, $prodB, 1, 'completed', 'bca_va', 10000, 15000);
        // Excluded unpaid / cancelled orders:
        $this->createPaidFixtureOrder($customer, $prodA, 1, 'pending', 'qris', 0, 10000);
        $this->createPaidFixtureOrder($customer, $prodB, 1, 'cancelled', 'bca_va', 0, 10000);

        $response = $this->actingAs($admin)->get(route('admin.analytics.index'));

        $response->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Admin/Analytics')
            ->where('stats.total_revenue', 217000)
            ->where('stats.gross_product_revenue', 200000)
            ->where('stats.net_product_revenue', 190000)
            ->where('stats.total_discount', 10000)
            ->where('stats.total_shipping', 27000)
            ->where('stats.paid_orders_count', 2)
            ->where('stats.pending_orders_count', 1)
            ->where('stats.cancelled_orders_count', 1)
            ->where('stats.average_order_value', 108500)
            ->where('stats.paid_units_sold', 3)
            ->has('byPaymentMethod', 2)
            ->has('transactions', 2)
        );
    }

    public function test_admin_analytics_filters_by_date_range_and_exports_valid_dompdf_document(): void
    {
        Cache::flush();

        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');
        $category = Category::create(['name' => 'SVT Wizard', 'slug' => 'svt-wizard', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Standee Wizard',
            'slug' => 'standee-wizard-1',
            'price' => 120000,
            'stock' => 20,
            'sold_count' => 3,
            'status' => 'active',
        ]);

        // Outside range (last month in Jakarta)
        $this->createPaidFixtureOrder(
            $customer,
            $product,
            1,
            'completed',
            'qris',
            0,
            10000,
            '2026-11-10 05:00:00'
        );

        // Inside range (2026-12-15 10:00 WIB -> 03:00 UTC)
        $recentOrder = $this->createPaidFixtureOrder(
            $customer,
            $product,
            2,
            'confirmed',
            'bca_va',
            0,
            20000,
            '2026-12-15 03:00:00'
        );

        $filtered = $this->actingAs($admin)->get(route('admin.analytics.index', [
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-31',
        ]));

        $filtered->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->where('stats.total_revenue', 260000)
            ->where('stats.paid_orders_count', 1)
            ->where('stats.paid_units_sold', 2)
            ->where('transactions.0.order_number', $recentOrder->order_number)
        );

        $pdfResponse = $this->actingAs($admin)->get(route('admin.analytics.export-pdf', [
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-31',
        ]));

        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
        $this->assertStringContainsString('.pdf', (string) $pdfResponse->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', (string) $pdfResponse->getContent());
    }

    public function test_non_admin_and_guest_cannot_access_analytics_or_export_pdf(): void
    {
        $customer = $this->createUser('customer');

        $this->get(route('admin.analytics.index'))->assertRedirect(route('login'));
        $this->get(route('admin.analytics.export-pdf'))->assertRedirect(route('login'));

        $this->actingAs($customer)
            ->get(route('admin.analytics.index'))
            ->assertRedirect(route('home'));

        $this->actingAs($customer)
            ->get(route('admin.analytics.export-pdf'))
            ->assertRedirect(route('home'));
    }
}
