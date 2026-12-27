<?php

namespace App\Console\Commands;

use App\Models\Commission;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PrivatizeCommissionAssets extends Command
{
    protected $signature = 'commissions:privatize-assets {--dry-run : Report files without moving them}';

    protected $description = 'Move legacy public commission uploads to the private local disk';

    public function handle(): int
    {
        $public = Storage::disk('public');
        $local = Storage::disk('local');
        $moved = 0;
        $skipped = 0;

        Commission::query()
            ->select(['id', 'reference_images', 'result_images'])
            ->orderBy('id')
            ->chunkById(100, function ($commissions) use ($public, $local, &$moved, &$skipped): void {
                foreach ($commissions as $commission) {
                    $paths = array_merge(
                        is_array($commission->reference_images) ? $commission->reference_images : [],
                        is_array($commission->result_images) ? $commission->result_images : []
                    );

                    foreach (array_unique($paths) as $path) {
                        if (! is_string($path)) {
                            continue;
                        }

                        $clean = ltrim(str_replace('\\', '/', $path), '/');
                        if (str_starts_with($clean, 'storage/')) {
                            $clean = substr($clean, strlen('storage/'));
                        }

                        if (
                            ! str_starts_with($clean, 'commissions/')
                            || str_contains($clean, '..')
                            || $local->exists($clean)
                            || ! $public->exists($clean)
                        ) {
                            $skipped++;

                            continue;
                        }

                        $this->line("Commission #{$commission->id}: {$clean}");
                        if (! $this->option('dry-run')) {
                            $contents = $public->get($clean);
                            if ($contents === null || ! $local->put($clean, $contents)) {
                                $this->error("Failed to copy {$clean}");

                                continue;
                            }
                            $public->delete($clean);
                        }
                        $moved++;
                    }
                }
            });

        $verb = $this->option('dry-run') ? 'would move' : 'moved';
        $this->info("Commission assets {$verb}: {$moved}; skipped: {$skipped}.");

        return self::SUCCESS;
    }
}
