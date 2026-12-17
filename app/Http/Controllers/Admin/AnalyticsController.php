<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SalesAnalyticsService;
use App\Support\SafeCache;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AnalyticsController extends Controller
{
    public function index(Request $request, SalesAnalyticsService $analyticsService)
    {
        $filters = $this->validateDateFilters($request);
        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;

        if (!$startDate && !$endDate) {
            $analytics = SafeCache::remember(
                SafeCache::KEY_ANALYTICS,
                300,
                fn () => $analyticsService->buildReport()
            );
        } else {
            $analytics = $analyticsService->buildReport($startDate, $endDate);
        }

        return Inertia::render('Admin/Analytics', [
            ...$analytics,
            'filters' => [
                'start_date' => $startDate ?? '',
                'end_date' => $endDate ?? '',
            ],
        ]);
    }

    /**
     * Generate and download a formatted sales & revenue report as PDF via DomPDF.
     */
    public function exportPdf(Request $request, SalesAnalyticsService $analyticsService)
    {
        $filters = $this->validateDateFilters($request);
        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;

        $report = $analyticsService->buildReport($startDate, $endDate);
        $report['exportedBy'] = $request->user()?->name ?? 'Admin NAPIRIPU';

        $pdf = Pdf::loadView('reports.sales-analytics-pdf', $report)
            ->setPaper('a4', 'portrait');

        $suffix = ($startDate || $endDate)
            ? ($startDate ?: 'awal') . '-sd-' . ($endDate ?: 'sekarang')
            : now('Asia/Jakarta')->format('Ymd-His');

        return $pdf->download("laporan-omset-penjualan-{$suffix}.pdf");
    }

    /**
     * @return array<string, string|null>
     */
    private function validateDateFilters(Request $request): array
    {
        return $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);
    }
}
