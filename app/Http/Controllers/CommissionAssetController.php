<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class CommissionAssetController extends Controller
{
    private const ALLOWED_EXTENSION_MIMES = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
    ];

    public function show(Commission $commission, string $kind, int $index): Response
    {
        $this->authorize('view', $commission);

        abort_unless(in_array($kind, ['reference', 'result'], true), 404);

        $images = $kind === 'reference'
            ? $commission->reference_images
            : $commission->result_images;
        $path = is_array($images) ? ($images[$index] ?? null) : null;

        abort_unless(
            is_string($path)
                && str_starts_with($path, 'commissions/')
                && ! str_contains($path, '..')
                && ! str_contains($path, '\\'),
            404
        );

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $contentType = self::ALLOWED_EXTENSION_MIMES[$extension] ?? null;
        abort_unless($contentType !== null, 404);

        $disk = Storage::disk('local');
        if (! $disk->exists($path)) {
            // Compatibility for legacy commission assets that were previously stored on the public disk.
            $disk = Storage::disk('public');
        }

        abort_unless($disk->exists($path), 404);

        return $disk->response($path, basename($path), [
            'Content-Type' => $contentType,
            'Content-Security-Policy' => "default-src 'none'; sandbox",
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ], 'inline');
    }
}
