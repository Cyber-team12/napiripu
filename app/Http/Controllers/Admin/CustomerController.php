<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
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

        // Calculate total spend for each customer
        $customers->getCollection()->transform(function ($customer) {
            $customer->total_spent = (int) Order::where('user_id', $customer->id)
                ->whereIn('status', ['completed', 'delivered', 'shipped', 'processing'])
                ->sum('total');
            return $customer;
        });

        $totalCustomers = User::where('role', 'customer')->count();
        $totalRevenue = (int) Order::whereIn('status', ['completed', 'delivered', 'shipped', 'processing'])->sum('total');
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

        return back()->with('success', 'Data customer berhasil diperbarui!');
    }

    public function destroy(User $customer)
    {
        $this->ensureCustomer($customer);

        DB::transaction(function () use ($customer) {
            $customer->delete();
        });

        return back()->with('success', 'Data customer berhasil dihapus!');
    }
}
