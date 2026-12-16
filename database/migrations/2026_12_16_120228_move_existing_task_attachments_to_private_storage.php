<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('tugas')
            ->select(['id', 'dokumen_nib', 'dokumen_sjph', 'screenshot_oss', 'screenshot_sihalal', 'laporan_tugas'])
            ->orderBy('id')
            ->chunkById(100, function ($tugasList): void {
                foreach ($tugasList as $tugas) {
                    foreach (['dokumen_nib', 'dokumen_sjph', 'screenshot_oss', 'screenshot_sihalal', 'laporan_tugas'] as $field) {
                        $path = $tugas->{$field};
                        if (! is_string($path) || ! str_starts_with($path, 'tugas/') || str_contains($path, '..')) {
                            continue;
                        }

                        $publicDisk = Storage::disk('public');
                        $privateDisk = Storage::disk('local');
                        if (! $publicDisk->exists($path)) {
                            continue;
                        }

                        if (! $privateDisk->exists($path) && ! $privateDisk->put($path, $publicDisk->get($path))) {
                            throw new RuntimeException('Failed to move a task attachment to private storage.');
                        }

                        if (! $publicDisk->delete($path) && $publicDisk->exists($path)) {
                            throw new RuntimeException('Failed to remove the public copy of a task attachment.');
                        }
                    }
                }
            });
    }

    public function down(): void
    {
        // Moving learner documents back to public storage would expose private data.
    }
};
