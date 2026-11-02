<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class SettingController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Settings', [
            'settings' => [
                'store_name' => config('app.name'),
                'store_email' => 'napiripu.store@gmail.com',
                'store_phone' => '+62 812-3456-7890',
                'store_address' => 'Jakarta, Indonesia',
                'shipping_policy' => 'Pengiriman domestik seluruh Indonesia',
                'return_policy' => 'Pengembalian dalam 7 hari',
            ],
        ]);
    }

    public function update()
    {
        return back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}
