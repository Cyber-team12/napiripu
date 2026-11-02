<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $promotions = Promotion::latest()->paginate(15);

        return Inertia::render('Admin/Promotions', [
            'promotions' => $promotions,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:promotions',
            'type' => 'required|in:percentage,fixed,free_shipping,bundle',
            'value' => 'required|integer|min:0',
            'min_purchase' => 'nullable|integer|min:0',
            'max_discount' => 'nullable|integer|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'per_user_limit' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'description' => 'nullable|string',
        ]);

        Promotion::create($request->all());

        return back()->with('success', 'Promosi berhasil dibuat!');
    }

    public function update(Request $request, Promotion $promotion)
    {
        if ($request->has('toggle_active')) {
            $promotion->update(['is_active' => !$promotion->is_active]);
            return back()->with('success', 'Status promosi diupdate!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:promotions,code,' . $promotion->id,
            'type' => 'required|in:percentage,fixed,free_shipping,bundle',
            'value' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $promotion->update($request->all());

        return back()->with('success', 'Promosi berhasil diperbarui!');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();
        return back()->with('success', 'Promosi berhasil dihapus!');
    }
}
