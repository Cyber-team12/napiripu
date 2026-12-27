<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\OrderShipmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class SettingController extends Controller
{
    public function index()
    {
        $profile = DB::table('store_settings')->find(1);

        return Inertia::render('Admin/Settings', [
            'fallbackCouriers' => OrderShipmentService::fallbackCouriers(),
            'settings' => [
                'store_name' => $profile?->store_name ?? config('app.name'),
                'store_email' => $profile?->store_email ?? 'napiripu.store@gmail.com',
                'store_phone' => $profile?->store_phone ?? '+62 812-3456-7890',
                'store_address' => $profile ? $profile->store_address : 'Jakarta, Indonesia',
                'shipping_policy' => 'Pengiriman domestik seluruh Indonesia',
                'return_policy' => 'Pengembalian dalam 7 hari',
            ],
        ]);
    }

    public function update(Request $request)
    {
        $profile = $request->validate([
            'store_name' => 'required|string|max:255',
            'store_email' => 'required|email|max:255',
            'store_phone' => 'required|string|max:30',
            'store_address' => 'nullable|string|max:500',
        ]);

        DB::table('store_settings')->upsert([['id' => 1, ...$profile]], ['id']);

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
