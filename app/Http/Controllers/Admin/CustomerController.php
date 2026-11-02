<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CustomerController extends Controller
{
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
            'filters' => $request->only(['search']),
        ]);
    }
}
