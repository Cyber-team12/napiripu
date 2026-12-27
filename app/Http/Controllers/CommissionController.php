<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use App\Support\CommissionCatalog;
use App\Support\CommissionPortfolio;
use App\Support\SafeCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class CommissionController extends Controller
{
    public function index(Request $request)
    {
        $myCommissions = $request->user()
            ? Commission::where('user_id', $request->user()->id)->latest()->get()
            : [];

        $requestedType = strtolower((string) $request->query('type', 'chibi'));
        $requestedStyle = strtolower((string) $request->query('style', 'half_body'));
        $serviceKeys = array_column(CommissionCatalog::services(), 'key');
        $requestedService = strtolower((string) $request->query('service', 'kpop_fanart'));

        return Inertia::render('Customer/Commission', [
            'porto' => CommissionPortfolio::forCommissions(),
            'portoJenis' => ['CHIBI', 'NORMAL'],
            'pricelist' => CommissionCatalog::pricelist(),
            'services' => CommissionCatalog::services(),
            'backgrounds' => CommissionCatalog::backgrounds(),
            'terms' => CommissionCatalog::terms(),
            'myCommissions' => $myCommissions,
            'initialSelection' => [
                'type' => in_array($requestedType, CommissionCatalog::TYPES, true) ? $requestedType : 'chibi',
                'style' => in_array($requestedStyle, CommissionCatalog::STYLES, true) ? $requestedStyle : 'half_body',
                'service_type' => in_array($requestedService, $serviceKeys, true) ? $requestedService : 'kpop_fanart',
                'tab' => $request->query('tab') === 'history' ? 'history' : 'order',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $serviceKeys = array_column(CommissionCatalog::services(), 'key');

        $validated = $request->validate([
            'type' => ['required', Rule::in(CommissionCatalog::TYPES)],
            'style' => ['required', Rule::in(CommissionCatalog::STYLES)],
            'service_type' => ['required', Rule::in($serviceKeys)],
            'usage_type' => ['required', Rule::in(CommissionCatalog::USAGE_TYPES)],
            'person_count' => ['required', 'integer', 'min:1', 'max:10'],
            'background' => ['required', Rule::in(CommissionCatalog::BACKGROUNDS)],
            'add_accessories' => ['nullable', 'boolean'],
            'is_rush' => ['nullable', 'boolean'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'delivery_contact' => ['required', 'string', 'max:150'],
            'preferred_deadline' => ['nullable', 'date', 'after_or_equal:today'],
            'agreed_to_terms' => ['accepted'],
            'reference_images' => ['nullable', 'array', 'max:5'],
            'reference_images.*' => ['image', 'mimes:jpeg,jpg,png,webp,gif', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:5120'],
        ], [
            'description.required' => 'Mohon jelaskan detail request ilustrasi Anda.',
            'description.min' => 'Deskripsi request minimal 10 karakter agar ilustrator memahami detail pesanan.',
            'delivery_contact.required' => 'Kontak pengiriman file (Email / WhatsApp / IG) wajib diisi.',
            'agreed_to_terms.accepted' => 'Anda harus menyetujui Syarat & Ketentuan serta Kebijakan Anti-AI terlebih dahulu.',
        ]);

        // Reference images must stay outside the public storage link.
        $referenceImages = [];
        if ($request->hasFile('reference_images')) {
            foreach ($request->file('reference_images') as $file) {
                $referenceImages[] = $file->store('commissions/references', 'local');
            }
        }

        $addAccessories = $request->boolean('add_accessories');
        $isRush = $request->boolean('is_rush');

        $breakdown = CommissionCatalog::calculateBreakdown(
            $validated['type'],
            $validated['style'],
            (int) $validated['person_count'],
            $validated['background'],
            $addAccessories,
            $isRush
        );

        $commission = Commission::create([
            'user_id' => $request->user()->id,
            'commission_number' => Commission::generateCommissionNumber(),
            'service_type' => $validated['service_type'],
            'usage_type' => $validated['usage_type'],
            'type' => $validated['type'],
            'style' => $validated['style'],
            'person_count' => (int) $validated['person_count'],
            'background' => $validated['background'],
            'add_accessories' => $addAccessories,
            'is_rush' => $isRush,
            'description' => trim($validated['description']),
            'delivery_contact' => trim($validated['delivery_contact']),
            'preferred_deadline' => $validated['preferred_deadline'] ?? null,
            'agreed_to_terms' => true,
            'agreed_at' => now(),
            'reference_images' => $referenceImages,
            'base_price' => $breakdown['base_price'],
            'background_fee' => $breakdown['background_fee'],
            'accessories_fee' => $breakdown['accessories_fee'],
            'rush_fee' => $breakdown['rush_fee'],
            'total_price' => $breakdown['total_price'],
            'max_revisions' => CommissionCatalog::DEFAULT_MAX_REVISIONS,
            'status' => 'pending',
        ]);

        SafeCache::forgetAdminSummaries();

        return redirect()
            ->route('commission.index', ['tab' => 'history'])
            ->with('success', "Pengajuan commission {$commission->commission_number} berhasil dikirim dan menunggu peninjauan Admin.");
    }

    public function cancel(Request $request, Commission $commission)
    {
        $this->authorize('update', $commission);

        if ($commission->status !== 'pending') {
            return back()->with('error', 'Commission yang sudah ditinjau atau diproses tidak dapat dibatalkan (Cancel = No Refund).');
        }

        $commission->update(['status' => 'cancelled']);
        SafeCache::forgetAdminSummaries();

        return back()->with('success', "Pengajuan {$commission->commission_number} berhasil dibatalkan.");
    }

    public function requestRevision(Request $request, Commission $commission)
    {
        $this->authorize('update', $commission);

        if (! in_array($commission->status, ['accepted', 'in_progress', 'completed'], true)) {
            return back()->with('error', 'Revisi hanya dapat diajukan saat commission disetujui, dikerjakan, atau telah selesai.');
        }

        if ($commission->revision_count >= $commission->max_revisions) {
            return back()->with('error', 'Kuota revisi gratis sudah mencapai batas maksimal ('.$commission->max_revisions.'x). Silakan hubungi Admin.');
        }

        $validated = $request->validate([
            'revision_notes' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'revision_notes.required' => 'Catatan revisi wajib diisi agar ilustrator mengetahui bagian yang perlu diperbaiki.',
            'revision_notes.min' => 'Catatan revisi minimal 5 karakter.',
        ]);

        $entry = '['.now('Asia/Jakarta')->format('d M Y H:i').'] '.trim($validated['revision_notes']);
        $combinedNotes = $commission->revision_notes
            ? $commission->revision_notes."\n".$entry
            : $entry;

        $commission->update([
            'status' => 'revision',
            'revision_count' => $commission->revision_count + 1,
            'revision_notes' => $combinedNotes,
        ]);

        SafeCache::forgetAdminSummaries();

        return back()->with('success', "Permintaan revisi untuk {$commission->commission_number} berhasil dikirim ke Admin.");
    }
}
