<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SalesAnalyticsService
{
    public const PAID_ORDER_STATUSES = Order::PAID_STATUSES;

    /**
     * Build aggregated sales, revenue, category, product, and transaction analytics.
     *
     * @return array<string, mixed>
     */
    public function buildReport(?string $startDate = null, ?string $endDate = null): array
    {
        $start = $startDate ? Carbon::parse($startDate, 'Asia/Jakarta')->startOfDay()->utc() : null;
        $end = $endDate ? Carbon::parse($endDate, 'Asia/Jakarta')->endOfDay()->utc() : null;

        $revenueSummary = $this->summarizeOrders($start, $end);
        $paidItemRows = $this->paidItemTotals($start, $end)->get();

        $paidProductMap = [];
        $paidCategoryMap = [];
        $paidUnitsTotal = 0;

        foreach ($paidItemRows as $row) {
            $units = (int) $row->units_sold;
            $revenue = (int) $row->product_revenue;
            $paidUnitsTotal += $units;

            $paidProductMap[(int) $row->product_id] = [
                'units' => $units,
                'revenue' => $revenue,
            ];

            $catId = (int) $row->category_id;
            if (! isset($paidCategoryMap[$catId])) {
                $paidCategoryMap[$catId] = ['units' => 0, 'revenue' => 0];
            }
            $paidCategoryMap[$catId]['units'] += $units;
            $paidCategoryMap[$catId]['revenue'] += $revenue;
        }

        $topProducts = $this->buildTopProducts($paidProductMap);
        $byCategory = $this->buildCategoryBreakdown($paidCategoryMap);
        $byPaymentMethod = $this->buildPaymentMethodBreakdown($start, $end);
        $transactions = $this->buildRecentPaidTransactions($start, $end);

        $topProduct = $paidUnitsTotal > 0 ? ($topProducts[0] ?? null) : null;
        $topCategory = $paidUnitsTotal > 0 ? ($byCategory[0] ?? null) : null;

        $totalStock = (int) Product::sum('stock');
        $totalSku = (int) Product::count();

        $stats = [
            'top_product_name' => $topProduct['name'] ?? '-',
            'top_product_sold' => (int) ($topProduct['sold_count'] ?? 0),
            'top_product_stock' => (int) ($topProduct['stock'] ?? 0),
            'top_category_name' => $topCategory['name'] ?? '-',
            'top_category_sold' => (int) ($topCategory['sold'] ?? 0),
            'top_category_stock' => (int) ($topCategory['stock'] ?? 0),
            'total_sold' => $paidUnitsTotal,
            'paid_units_sold' => $paidUnitsTotal,
            'total_stock' => $totalStock,
            'total_sku' => $totalSku,
            'total_revenue' => $revenueSummary['total_revenue'],
            'gross_product_revenue' => $revenueSummary['gross_product_revenue'],
            'net_product_revenue' => $revenueSummary['net_product_revenue'],
            'total_discount' => $revenueSummary['total_discount'],
            'total_shipping' => $revenueSummary['total_shipping'],
            'paid_orders_count' => $revenueSummary['paid_orders_count'],
            'pending_orders_count' => $revenueSummary['pending_orders_count'],
            'cancelled_orders_count' => $revenueSummary['cancelled_orders_count'],
            'average_order_value' => $revenueSummary['average_order_value'],
        ];

        return [
            'stats' => $stats,
            'byCategory' => $byCategory,
            'topProducts' => $topProducts,
            'byPaymentMethod' => $byPaymentMethod,
            'transactions' => $transactions,
            'period' => $this->formatPeriodMeta($startDate, $endDate),
        ];
    }

    /**
     * @return array<string, int>
     */
    private function summarizeOrders(?Carbon $start, ?Carbon $end): array
    {
        $paidQuery = Order::paid();
        $this->applyDateRange($paidQuery, 'created_at', $start, $end);

        $paidAgg = $paidQuery->selectRaw(
            'COALESCE(SUM(total), 0) as total_revenue, '.
            'COALESCE(SUM(subtotal), 0) as gross_product_revenue, '.
            'COALESCE(SUM(discount_amount), 0) as total_discount, '.
            'COALESCE(SUM(shipping_cost), 0) as total_shipping, '.
            'COUNT(*) as paid_orders_count'
        )->first();

        $totalRevenue = (int) ($paidAgg->total_revenue ?? 0);
        $grossProductRevenue = (int) ($paidAgg->gross_product_revenue ?? 0);
        $totalDiscount = (int) ($paidAgg->total_discount ?? 0);
        $totalShipping = (int) ($paidAgg->total_shipping ?? 0);
        $paidOrdersCount = (int) ($paidAgg->paid_orders_count ?? 0);

        $pendingQuery = Order::query()->where('status', 'pending');
        $this->applyDateRange($pendingQuery, 'created_at', $start, $end);

        $cancelledQuery = Order::query()->whereIn('status', ['cancelled', 'refunded']);
        $this->applyDateRange($cancelledQuery, 'created_at', $start, $end);

        return [
            'total_revenue' => $totalRevenue,
            'gross_product_revenue' => $grossProductRevenue,
            'net_product_revenue' => max(0, $grossProductRevenue - $totalDiscount),
            'total_discount' => $totalDiscount,
            'total_shipping' => $totalShipping,
            'paid_orders_count' => $paidOrdersCount,
            'pending_orders_count' => $pendingQuery->count(),
            'cancelled_orders_count' => $cancelledQuery->count(),
            'average_order_value' => $paidOrdersCount > 0 ? (int) round($totalRevenue / $paidOrdersCount) : 0,
        ];
    }

    public function topSellingProducts(int $limit = 5): array
    {
        return $this->paidItemTotals()
            ->with('product:id,name,category_id', 'product.category:id,name')
            ->orderByDesc('units_sold')
            ->orderByDesc('product_revenue')
            ->orderBy('order_items.product_id')
            ->limit($limit)
            ->get()
            ->map(fn (OrderItem $row) => [
                'id' => $row->product_id,
                'name' => $row->product->name,
                'category' => $row->product->category?->toArray(),
                'sold_count' => (int) $row->units_sold,
                'revenue' => (int) $row->product_revenue,
            ])
            ->toArray();
    }

    private function paidItemTotals(?Carbon $start = null, ?Carbon $end = null): Builder
    {
        $paidOrders = Order::paid()->select('id');
        $this->applyDateRange($paidOrders, 'created_at', $start, $end);

        return OrderItem::query()
            ->whereIn('order_items.order_id', $paidOrders)
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select(
                'order_items.product_id',
                'products.category_id',
                DB::raw('SUM(order_items.quantity) as units_sold'),
                DB::raw('SUM(order_items.subtotal) as product_revenue')
            )
            ->groupBy('order_items.product_id', 'products.category_id');
    }

    /**
     * @param  array<int, array{units: int, revenue: int}>  $paidProductMap
     * @return array<int, array<string, mixed>>
     */
    private function buildTopProducts(array $paidProductMap): array
    {
        $products = Product::with('category:id,name')
            ->get(['id', 'category_id', 'name', 'sku', 'stock', 'low_stock_threshold', 'price', 'sale_price']);

        return $products
            ->map(function (Product $p) use ($paidProductMap) {
                $paidUnits = $paidProductMap[$p->id]['units'] ?? 0;
                $paidRevenue = $paidProductMap[$p->id]['revenue'] ?? 0;

                return [
                    'id' => $p->id,
                    'category_id' => $p->category_id,
                    'category' => $p->category ? ['id' => $p->category->id, 'name' => $p->category->name] : null,
                    'name' => $p->name,
                    'sku' => $p->sku,
                    'stock' => (int) $p->stock,
                    'low_stock_threshold' => (int) $p->low_stock_threshold,
                    'sold_count' => $paidUnits,
                    'paid_units' => $paidUnits,
                    'price' => (int) ($p->sale_price ?: $p->price),
                    'revenue' => $paidRevenue,
                ];
            })
            ->sortBy([
                ['revenue', 'desc'],
                ['sold_count', 'desc'],
                ['id', 'asc'],
            ])
            ->take(10)
            ->values()
            ->all();
    }

    /**
     * @param  array<int, array{units: int, revenue: int}>  $paidCategoryMap
     * @return array<int, array<string, mixed>>
     */
    private function buildCategoryBreakdown(array $paidCategoryMap): array
    {
        $categories = DB::table('categories')
            ->leftJoin('products', 'categories.id', '=', 'products.category_id')
            ->select(
                'categories.id',
                'categories.name',
                DB::raw('COALESCE(SUM(products.stock), 0) as stock')
            )
            ->groupBy('categories.id', 'categories.name')
            ->get();

        return $categories
            ->map(function ($cat) use ($paidCategoryMap) {
                $catId = (int) $cat->id;
                $paidUnits = $paidCategoryMap[$catId]['units'] ?? 0;
                $paidRevenue = $paidCategoryMap[$catId]['revenue'] ?? 0;

                return [
                    'name' => $cat->name,
                    'sold' => $paidUnits,
                    'paid_units' => $paidUnits,
                    'stock' => (int) $cat->stock,
                    'revenue' => $paidRevenue,
                ];
            })
            ->sortBy([
                ['revenue', 'desc'],
                ['sold', 'desc'],
                ['name', 'asc'],
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildPaymentMethodBreakdown(?Carbon $start, ?Carbon $end): array
    {
        $query = Payment::query()
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->where('payments.status', 'paid')
            ->whereIn('orders.status', self::PAID_ORDER_STATUSES);

        $this->applyDateRange($query, 'orders.created_at', $start, $end);

        return $query
            ->select(
                'payments.payment_method',
                DB::raw('COUNT(DISTINCT orders.id) as orders_count'),
                DB::raw('COALESCE(SUM(orders.total), 0) as revenue')
            )
            ->groupBy('payments.payment_method')
            ->orderByDesc('revenue')
            ->get()
            ->map(fn ($row) => [
                'method' => $row->payment_method,
                'label' => $this->paymentMethodLabel($row->payment_method),
                'orders_count' => (int) $row->orders_count,
                'revenue' => (int) $row->revenue,
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildRecentPaidTransactions(?Carbon $start, ?Carbon $end): array
    {
        $query = Order::paid()
            ->with(['user:id,name', 'payment:id,order_id,payment_method,status'])
            ->withCount('items');

        $this->applyDateRange($query, 'created_at', $start, $end);

        return $query
            ->latest('created_at')
            ->limit(100)
            ->get()
            ->map(fn (Order $order) => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'date' => $order->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') ?? '-',
                'customer_name' => $order->user?->name ?? $order->shipping_name ?? '-',
                'items_count' => (int) $order->items_count,
                'payment_method' => $order->payment?->payment_method ?? '-',
                'payment_label' => $this->paymentMethodLabel($order->payment?->payment_method),
                'subtotal' => (int) $order->subtotal,
                'discount_amount' => (int) $order->discount_amount,
                'shipping_cost' => (int) $order->shipping_cost,
                'total' => (int) $order->total,
                'status' => $order->status,
                'status_label' => $this->orderStatusLabel($order->status),
            ])
            ->all();
    }

    private function applyDateRange(Builder $query, string $column, ?Carbon $start, ?Carbon $end): void
    {
        if ($start) {
            $query->where($column, '>=', $start);
        }
        if ($end) {
            $query->where($column, '<=', $end);
        }
    }

    private function paymentMethodLabel(?string $method): string
    {
        if (! $method) {
            return '-';
        }

        return match (strtolower(trim($method))) {
            'qris' => 'QRIS',
            'bca_va', 'bank_bca' => 'BCA Virtual Account',
            default => Str::headline($method),
        };
    }

    private function orderStatusLabel(string $status): string
    {
        return match ($status) {
            'confirmed' => 'Dikonfirmasi',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'delivered' => 'Diterima',
            'completed' => 'Selesai',
            default => Str::headline($status),
        };
    }

    /**
     * @return array<string, string|null>
     */
    private function formatPeriodMeta(?string $startDate, ?string $endDate): array
    {
        if (! $startDate && ! $endDate) {
            return [
                'start_date' => null,
                'end_date' => null,
                'label' => 'Semua Periode',
                'generated_at' => now('Asia/Jakarta')->format('d M Y, H:i').' WIB',
            ];
        }

        $startLabel = $startDate ? Carbon::parse($startDate, 'Asia/Jakarta')->format('d M Y') : 'Awal';
        $endLabel = $endDate ? Carbon::parse($endDate, 'Asia/Jakarta')->format('d M Y') : 'Sekarang';

        return [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'label' => "{$startLabel} - {$endLabel}",
            'generated_at' => now('Asia/Jakarta')->format('d M Y, H:i').' WIB',
        ];
    }
}
