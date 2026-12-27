<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderPaymentService;
use App\Support\SafeCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class CustomerController extends Controller
{
    private function ensureCustomer(User $customer): void
    {
        abort_unless($customer->isCustomer(), 404);
    }

    public function index(Request $request)
    {
        $query = User::where('role', 'customer')
            ->withCount('orders')
            ->withSum([
                'orders as total_spent' => fn ($orders) => $orders->paid(),
            ], 'total')
            ->with(['orders' => function ($q) {
                $q->latest()->limit(5);
            }]);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        $customers->getCollection()->transform(function ($customer) {
            $customer->total_spent = (int) $customer->total_spent;

            return $customer;
        });

        $totalCustomers = User::where('role', 'customer')->count();
        $totalRevenue = (int) Order::paid()->sum('total');
        $avgSpent = $totalCustomers > 0 ? round($totalRevenue / $totalCustomers) : 0;

        $stats = [
            'total_customers' => $totalCustomers,
            'total_revenue' => $totalRevenue,
            'avg_spent' => $avgSpent,
        ];

        return Inertia::render('Admin/Customers', [
            'customers' => $customers,
            'stats' => $stats,
            'filters' => (object) $request->only(['search']),
        ]);
    }

    public function update(Request $request, User $customer)
    {
        $this->ensureCustomer($customer);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($customer->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $customer->update($validated);
        SafeCache::forgetAdminSummaries();

        return back()->with('success', 'Data customer berhasil diperbarui!');
    }

    public function destroy(User $customer, OrderPaymentService $orderPaymentService)
    {
        DB::transaction(function () use ($customer, $orderPaymentService) {
            $lockedCustomer = User::whereKey($customer->id)->lockForUpdate()->firstOrFail();
            $this->ensureCustomer($lockedCustomer);

            // The cascade removes order items, so release unpaid reservations first.
            $pendingOrders = $lockedCustomer->orders()->pending()->orderBy('id')->lockForUpdate()->get(['id']);
            foreach ($pendingOrders as $order) {
                $orderPaymentService->cancelAndRestoreStock($order, 'failed');
            }

            $lockedCustomer->delete();
        });
        SafeCache::forgetStorefrontAndAnalytics();

        return back()->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
