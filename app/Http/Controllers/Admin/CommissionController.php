<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commission;
use App\Support\CommissionCatalog;
use App\Support\SafeCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class CommissionController extends Controller
{
    public function index(Request $request)
    {
        $query = Commission::with('user:id,name,email,phone');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('commission_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('delivery_contact', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('usage_type')) {
            $query->where('usage_type', $request->usage_type);
        }

        if ($request->boolean('rush_only')) {
            $query->where('is_rush', true);
        }

        $commissions = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'pending' => Commission::where('status', 'pending')->count(),
            'active' => Commission::whereIn('status', ['accepted', 'in_progress', 'revision'])->count(),
            'completed' => Commission::where('status', 'completed')->count(),
            'total' => Commission::count(),
            'rush_pending' => Commission::where('status', 'pending')->where('is_rush', true)->count(),
        ];

        return Inertia::render('Admin/Commissions', [
            'commissions' => $commissions,
            'stats' => $stats,
            'filters' => $request->only(['search', 'status', 'type', 'usage_type', 'rush_only']),
            'statusOptions' => CommissionCatalog::STATUSES,
            'services' => CommissionCatalog::services(),
            'backgrounds' => CommissionCatalog::backgrounds(),
        ]);
    }

    public function update(Request $request, Commission $commission)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(CommissionCatalog::STATUSES)],
            'total_price' => ['required', 'integer', 'min:0'],
            'revision_count' => ['nullable', 'integer', 'min:0', 'max:20'],
            'max_revisions' => ['nullable', 'integer', 'min:1', 'max:20'],
            'deadline_at' => ['nullable', 'date'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
            'remove_result_images' => ['nullable', 'array'],
            'remove_result_images.*' => ['string'],
            'result_images' => ['nullable', 'array', 'max:5'],
            'result_images.*' => ['image', 'mimes:jpeg,jpg,png,webp,gif', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:5120'],
        ]);

        $existingResults = is_array($commission->result_images) ? $commission->result_images : [];
        $toRemove = is_array($validated['remove_result_images'] ?? null) ? $validated['remove_result_images'] : [];

        $keptResults = [];
        foreach ($existingResults as $path) {
            if (in_array($path, $toRemove, true)) {
                $this->deleteStoredCommissionFile($path);
            } else {
                $keptResults[] = $path;
            }
        }

        if ($request->hasFile('result_images')) {
            foreach ($request->file('result_images') as $file) {
                if (count($keptResults) >= 5) {
                    break;
                }
                $keptResults[] = $file->store('commissions/results', 'local');
            }
        }

        $maxRevisions = isset($validated['max_revisions'])
            ? (int) $validated['max_revisions']
            : ($commission->max_revisions ?: CommissionCatalog::DEFAULT_MAX_REVISIONS);

        $revisionCount = isset($validated['revision_count'])
            ? min((int) $validated['revision_count'], $maxRevisions)
            : $commission->revision_count;

        $commission->update([
            'status' => $validated['status'],
            'total_price' => (int) $validated['total_price'],
            'revision_count' => $revisionCount,
            'max_revisions' => $maxRevisions,
            'deadline_at' => ! empty($validated['deadline_at']) ? $validated['deadline_at'] : null,
            'admin_notes' => filled($validated['admin_notes'] ?? null) ? trim($validated['admin_notes']) : null,
            'result_images' => $keptResults,
        ]);

        SafeCache::forgetAdminSummaries();

        return back()->with('success', "Commission {$commission->commission_number} berhasil diperbarui.");
    }

    public function destroy(Commission $commission)
    {
        foreach ([$commission->reference_images ?? [], $commission->result_images ?? []] as $group) {
            if (! is_array($group)) {
                continue;
            }
            foreach ($group as $path) {
                if (is_string($path)) {
                    $this->deleteStoredCommissionFile($path);
                }
            }
        }

        $number = $commission->commission_number;
        $commission->delete();
        SafeCache::forgetAdminSummaries();

        return back()->with('success', "Data commission {$number} berhasil dihapus.");
    }

    private function deleteStoredCommissionFile(string $path): void
    {
        $cleanPath = ltrim($path, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, strlen('storage/'));
        }
        if (
            str_starts_with($cleanPath, 'commissions/')
            && ! str_contains($cleanPath, '..')
            && ! str_contains($cleanPath, '\\')
        ) {
            Storage::disk('local')->delete($cleanPath);
            Storage::disk('public')->delete($cleanPath);
        }
    }
}
