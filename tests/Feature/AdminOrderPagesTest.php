<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderShipmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class AdminOrderPagesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $customer;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake();
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($this->admin);
        $this->customer = User::factory()->create(['name' => 'Surya Putra', 'role' => 'customer']);
        $this->product = Category::create(['name' => 'Merch', 'slug' => 'merch'])
            ->products()->create([
                'name' => 'Pin Bintang', 'slug' => 'pin-bintang', 'price' => 25000, 'weight' => 200, 'stock' => 4,
            ]);
    }

    private function order(string $status): Order
    {
        $subtotal = $this->product->price * 2;
        $order = $this->customer->orders()->create([
            'order_number' => Order::generateOrderNumber(),
            'status' => $status,
            'subtotal' => $subtotal,
            'shipping_cost' => 10000,
            'total' => $subtotal + 10000,
            'shipping_name' => $this->customer->name,
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Mawar No. 1',
            'shipping_city' => 'Bandung',
            'shipping_province' => 'Jawa Barat',
            'shipping_postal_code' => '40132',
        ]);
        $order->items()->create([
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'price' => $this->product->price,
            'quantity' => 2,
            'subtotal' => $subtotal,
        ]);
        $order->payment()->create([
            'payment_method' => 'bank_transfer',
            'status' => $status === 'pending' ? 'pending' : 'paid',
            'amount' => $order->total,
        ]);

        return $order;
    }

    public function test_search_links_the_filtered_order_to_its_items_payment_and_shipment(): void
    {
        $this->order('pending');
        $order = $this->order('shipped');
        $order->shipment()->create([
            'courier_code' => 'jne', 'status' => 'in_transit', 'tracking_number' => 'JNE-105',
        ]);

        $this->get(route('admin.orders.index', ['search' => 'Surya', 'status' => 'shipped']))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Orders')
                ->where('filters.search', 'Surya')
                ->has('orders.data', 1)
                ->where('orders.data.0.id', $order->id)
                ->where('orders.data.0.user.name', $this->customer->name)
            );

        $this->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/OrderDetail')
                ->where('order.id', $order->id)
                ->where('order.items.0.product.id', $this->product->id)
                ->where('order.payment.amount', 60000)
                ->where('order.shipment.tracking_number', 'JNE-105')
                ->where('defaultWeight', 400)
            );
    }

    public function test_payment_filter_preserves_totals_across_all_statuses(): void
    {
        $pending = $this->order('pending');
        $this->order('confirmed');

        $this->get(route('admin.payments.index', ['status' => 'pending']))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Payments')
                ->has('payments.data', 1)
                ->where('payments.data.0.order.id', $pending->id)
                ->where('payments.data.0.order.user.id', $this->customer->id)
                ->where('stats.pending', 1)
                ->where('stats.verified', 1)
                ->where('stats.total_amount', 60000)
            );
    }

    public function test_pending_order_only_advances_after_payment_verification(): void
    {
        $order = $this->order('pending');
        $url = route('admin.orders.status', $order);

        foreach (['confirmed', 'processing', 'shipped', 'delivered', 'completed', 'refunded'] as $status) {
            $this->patch($url, ['status' => $status])->assertSessionHas('error');
            $this->assertSame('pending', $order->refresh()->status);
        }

        $this->get(route('admin.orders.show', $order))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('allowedStatuses', ['cancelled'])
            ->where('canManageShipment', false)
        );
        $this->get(route('admin.dashboard'))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('stats.total_revenue', 0)
        );

        $this->patch(route('admin.payments.verify', $order->payment), ['status' => 'paid'])->assertSessionHas('success');
        $this->assertSame('confirmed', $order->refresh()->status);
        $this->assertSame('pending', $order->shipment->status);
        $this->patch($url, ['status' => 'cancelled', 'expected_status' => 'pending'])->assertSessionHas('error');
        $this->assertSame('confirmed', $order->refresh()->status);
        $this->get(route('admin.orders.show', $order))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('allowedStatuses', fn ($options) => $options->contains('processing') && ! $options->contains('pending'))
            ->where('canManageShipment', true)
        );
        $this->patch($url, ['status' => 'processing'])->assertSessionHas('success');
        $this->patch($url, ['status' => 'pending'])->assertSessionHas('error');
        $this->assertSame('processing', $order->refresh()->status);
        $this->assertSame('paid', $order->payment->status);
    }

    public function test_cancelled_and_refunded_orders_cannot_be_reopened_from_the_status_menu(): void
    {
        foreach (['cancelled', 'refunded'] as $status) {
            $order = $this->order($status);
            $this->patch(route('admin.orders.status', $order), ['status' => 'confirmed'])->assertSessionHas('error');
            $this->assertSame($status, $order->refresh()->status);
            $this->get(route('admin.orders.show', $order))->assertInertia(fn (AssertableInertia $page) => $page
                ->has('allowedStatuses', 0)
                ->where('canManageShipment', false)
            );
        }
    }

    public function test_unpaid_orders_cannot_create_shipments_even_if_the_order_was_marked_confirmed(): void
    {
        foreach (['pending', 'confirmed'] as $status) {
            $order = $this->order($status);
            $order->payment->update(['status' => 'pending']);
            $this->post(route('admin.shipping.store'), [
                'order_id' => $order->id, 'courier_code' => 'jne', 'status' => 'in_transit',
            ])->assertSessionHas('error');

            $this->assertSame($status, $order->refresh()->status);
            $this->assertNull($order->shipment);
        }
        Http::assertNothingSent();
    }

    public function test_shipment_creation_rechecks_payment_before_saving(): void
    {
        $order = $this->order('confirmed')->load('payment');
        $order->payment()->update(['status' => 'refunded']);

        $this->expectException(ValidationException::class);
        app(OrderShipmentService::class)->ensureShipmentForOrder($order);
    }

    public function test_tracking_an_old_shipment_does_not_confirm_an_unpaid_order_or_book_a_pickup(): void
    {
        config(['services.biteship.api_key' => 'biteship_test_local']);
        $order = $this->order('pending');
        $shipment = $order->shipment()->create([
            'courier_code' => 'jne', 'status' => 'pending', 'tracking_number' => 'JNE-108',
        ]);
        $this->post(route('admin.shipping.book-biteship', $shipment))->assertSessionHas('error');
        Http::assertNothingSent();
        $this->patch(route('admin.shipping.update', $shipment), ['status' => 'in_transit'])->assertSessionHas('error');
        $this->assertSame('pending', $shipment->refresh()->status);

        app(OrderShipmentService::class)->handleBiteshipWebhook(['waybill_id' => 'JNE-108', 'status' => 'delivered']);
        $this->assertSame('delivered', $shipment->refresh()->status);
        $this->assertSame('pending', $order->refresh()->status);
    }

    public function test_ready_count_only_includes_eligible_orders_with_or_without_pending_shipments(): void
    {
        $legacy = $this->order('confirmed');
        $legacy->payment()->delete();
        $this->order('confirmed')->payment()->update(['status' => 'pending']);
        foreach (['processing', 'pending', 'cancelled', 'refunded', 'completed'] as $status) {
            $this->order($status)->shipment()->create(['courier_code' => 'jne', 'status' => 'pending']);
        }

        $this->get(route('admin.shipping.index'))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('stats.ready', 2)
            ->has('ordersReadyToShip', 1)
            ->where('ordersReadyToShip.0.id', $legacy->id)
            ->has('shipments.data', 5)
            ->where('shipments.data', fn ($items) => ! $items->firstWhere('order.status', 'pending')['can_manage'])
        );
    }

    public function test_shipping_search_keeps_unbooked_paid_orders_separate_from_shipments(): void
    {
        $this->order('pending');
        $ready = $this->order('confirmed');
        $shipped = $this->order('shipped');
        $shipped->shipment()->create([
            'courier_code' => 'jne', 'status' => 'in_transit', 'tracking_number' => 'JNE-106',
        ]);
        $this->order('shipped')->shipment()->create([
            'courier_code' => 'jne', 'status' => 'in_transit', 'tracking_number' => 'JNE-107',
        ]);

        $this->get(route('admin.shipping.index', ['search' => 'JNE-106', 'status' => 'in_transit']))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Shipping')
                ->has('shipments.data', 1)
                ->where('shipments.data.0.order.id', $shipped->id)
                ->has('ordersReadyToShip', 1)
                ->where('ordersReadyToShip.0.id', $ready->id)
                ->where('ordersReadyToShip.0.default_weight', 400)
                ->where('stats.ready', 1)
                ->where('stats.shipped', 2)
                ->where('stats.unpaid', 1)
            );
    }

    public function test_customer_search_counts_pending_orders_without_adding_them_to_spending(): void
    {
        User::factory()->create(['role' => 'customer', 'name' => 'Ayu']);
        $this->order('completed');
        $this->order('pending');

        $this->get(route('admin.customers.index', ['search' => $this->customer->email]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Customers')
                ->has('customers.data', 1)
                ->where('customers.data.0.id', $this->customer->id)
                ->where('customers.data.0.orders_count', 2)
                ->where('customers.data.0.total_spent', 60000)
                ->where('stats.total_customers', 2)
                ->where('stats.total_revenue', 60000)
                ->where('stats.avg_spent', 30000)
            );
    }

    public function test_customer_totals_and_dashboard_include_confirmed_sales_once(): void
    {
        $this->order('confirmed');
        $this->order('shipped');
        $this->order('pending');

        $this->get(route('admin.dashboard'))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('stats.total_revenue', 120000)
        );
        $this->get(route('admin.customers.index'))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('stats.total_revenue', 120000)
            ->where('stats.avg_spent', 120000)
            ->where('customers.data.0.total_spent', 120000)
        );
    }

    public function test_stock_warnings_use_the_inventory_threshold_and_separate_sold_out_products(): void
    {
        $this->product->update(['stock' => 17, 'low_stock_threshold' => 17]);
        $this->assertTrue($this->product->is_low_stock);
        foreach (['sold-out' => 0, 'available' => 8] as $slug => $stock) {
            $this->product->category->products()->create([
                'name' => $slug, 'slug' => $slug, 'price' => 20000, 'stock' => $stock, 'low_stock_threshold' => 5,
            ]);
        }

        $this->get(route('admin.dashboard'))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('stats.low_stock', 1)
            ->where('stats.out_of_stock', 1)
            ->has('lowStockList', 1)
            ->where('lowStockList.0.id', $this->product->id)
        );
        $this->get(route('admin.inventory.index'))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('stats.low_stock', 1)
            ->where('stats.out_of_stock', 1)
        );
        $this->get(route('admin.notifications.index'))->assertInertia(fn (AssertableInertia $page) => $page
            ->has('notifications', 2)
            ->where('notifications', fn ($items) => $items->firstWhere('type', 'stock')['id'] === 'stk-'.$this->product->id)
        );
    }

    public function test_notifications_include_the_new_order_pending_payment_and_low_stock(): void
    {
        $order = $this->order('pending');

        $this->get(route('admin.notifications.index'))->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Notifications')
                ->where('unreadCount', 3)
                ->has('notifications', 3)
                ->where('notifications', fn ($items) => $items->pluck('id')->sort()->values()->all() === [
                    'ord-'.$order->id, 'pay-'.$order->payment->id, 'stk-'.$this->product->id,
                ])
            );
    }

    public function test_marking_all_as_read_only_affects_existing_notifications_for_this_admin(): void
    {
        $this->freezeTime();
        $this->order('pending');
        $url = route('admin.notifications.index');
        $this->from($url)->patch(route('admin.notifications.read'))->assertRedirect($url);

        $this->actingAs($this->admin->fresh())->get($url)->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->missing('auth.user.notifications_read_at')
                ->has('notifications', 3)
                ->where('unreadCount', 0)
                ->where('notifications', fn ($items) => $items->every('read', true))
            );

        $otherAdmin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($otherAdmin)->get($url)->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->where('unreadCount', 3));

        $this->travel(1)->second();
        $this->order('pending');
        $this->actingAs($this->admin->fresh())->get($url)->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->has('notifications', 5)
                ->where('unreadCount', 2)
                ->where('notifications.0.read', false)
                ->where('notifications.1.read', false)
                ->where('notifications.2.read', true)
            );
    }

    public function test_inventory_distinguishes_reservations_from_sales_and_stops_counting_cancelled_items(): void
    {
        $order = $this->order('pending');
        $this->order('completed');
        $this->get(route('admin.inventory.index'))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('inventoryLog.total', 2)
            ->where('inventoryLog.data', fn ($rows) => $rows->pluck('note')->sort()->values()->all() === ['Penjualan', 'Reservasi'])
        );
        $this->patch(route('admin.orders.status', $order), ['status' => 'cancelled'])->assertSessionHas('success');
        $this->get(route('admin.inventory.index'))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('inventoryLog.total', 1)
            ->where('inventoryLog.data.0.note', 'Penjualan')
        );
    }

    public function test_inventory_paginates_adjustments_and_order_items_together(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->order('completed');
        }
        $this->travel(1)->minute();
        $this->patch(route('admin.inventory.adjust', $this->product), ['type' => 'in', 'quantity' => 4])
            ->assertSessionHas('success');

        $this->get(route('admin.inventory.index'))->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('inventoryLog.total', 11)
                ->has('inventoryLog.data', 10)
                ->where('inventoryLog.data.0.type', 'in')
                ->where('inventoryLog.data.0.qty', 4)
                ->where('inventoryLog.data.1.type', 'out')
                ->where('inventoryLog.data.1.qty', 2)
            );

        $this->get(route('admin.inventory.index', ['log_page' => 2]))->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('products.current_page', 1)
                ->where('inventoryLog.current_page', 2)
                ->has('inventoryLog.data', 1)
                ->where('inventoryLog.data.0.note', 'Penjualan')
            );
    }
}
