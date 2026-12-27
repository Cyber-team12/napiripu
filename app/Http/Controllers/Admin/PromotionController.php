<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use App\Support\SafeCache;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $promotions = Promotion::latest()->paginate(15);

        return Inertia::render('Admin/Promotions', [
            'promotions' => $promotions,
            'activeCount' => Promotion::where('is_active', true)->count(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateAndNormalize($request);

        Promotion::create($data);
        SafeCache::forgetStorefrontAndAnalytics();

        return back()->with('success', 'Promosi berhasil dibuat!');
    }

    public function update(Request $request, Promotion $promotion)
    {
        if ($request->boolean('toggle_active')) {
            $promotion->update(['is_active' => ! $promotion->is_active]);
            SafeCache::forgetStorefrontAndAnalytics();

            return back()->with('success', 'Status promosi diupdate!');
        }

        $data = $this->validateAndNormalize($request, $promotion);

        $promotion->update($data);
        SafeCache::forgetStorefrontAndAnalytics();

        return back()->with('success', 'Promosi berhasil diperbarui!');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();
        SafeCache::forgetStorefrontAndAnalytics();

        return back()->with('success', 'Promosi berhasil dihapus!');
    }

    /**
     * Validate request payload and normalize defaults matching promotions table constraints.
     *
     * @return array<string, mixed>
     */
    private function validateAndNormalize(Request $request, ?Promotion $existing = null): array
    {
        $normalizedCode = strtoupper(trim((string) $request->input('code', '')));
        $request->merge(['code' => $normalizedCode]);

        $type = (string) $request->input('type', '');
        $valueRules = match ($type) {
            'percentage' => ['required', 'integer', 'min:1', 'max:100'],
            'free_shipping' => ['nullable', 'integer', 'min:0'],
            default => ['required', 'integer', 'min:1'],
        };

        $endsAtRules = ['nullable', 'date'];
        if ($request->filled('starts_at')) {
            $endsAtRules[] = 'after_or_equal:starts_at';
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', Rule::unique('promotions', 'code')->ignore($existing?->id)],
            'type' => ['required', Rule::in(['percentage', 'fixed', 'free_shipping', 'bundle'])],
            'value' => $valueRules,
            'min_purchase' => ['nullable', 'integer', 'min:0'],
            'max_discount' => ['nullable', 'integer', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'per_user_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => $endsAtRules,
            'is_active' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        return [
            'name' => trim($validated['name']),
            'code' => $normalizedCode,
            'type' => $validated['type'],
            'value' => (int) ($validated['value'] ?? 0),
            'min_purchase' => (int) ($validated['min_purchase'] ?? 0),
            'max_discount' => ($validated['type'] === 'percentage' && ! empty($validated['max_discount']))
                ? (int) $validated['max_discount']
                : null,
            'usage_limit' => ! empty($validated['usage_limit'])
                ? (int) $validated['usage_limit']
                : null,
            'per_user_limit' => (int) ($validated['per_user_limit'] ?? 1),
            'starts_at' => ! empty($validated['starts_at'])
                ? Carbon::parse($validated['starts_at'], 'Asia/Jakarta')->startOfDay()->utc()
                : null,
            'ends_at' => ! empty($validated['ends_at'])
                ? Carbon::parse($validated['ends_at'], 'Asia/Jakarta')->endOfDay()->utc()
                : null,
            'is_active' => array_key_exists('is_active', $validated)
                ? (bool) $validated['is_active']
                : ($existing?->is_active ?? true),
            'description' => filled($validated['description'] ?? null)
                ? trim($validated['description'])
                : null,
        ];
    }
}
