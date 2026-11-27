<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\LotStatus;
use App\Models\Lot;
use App\Models\LotMedia;
use App\Support\DemoPhotos;
use Illuminate\Database\Seeder;

/**
 * Foto's bij de demokavels. Lokaal en op een demo-omgeving, nooit op productie.
 * Welke foto bij welke kavel hoort, staat in App\Support\DemoPhotos.
 *
 * Opnieuw draaien vervangt alleen eerdere demofoto's (Unsplash of Pexels per
 * URL). Foto's die een verkoper zelf uploadde blijven altijd staan.
 */
final class DemoPhotoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('DemoPhotoSeeder draait niet op productie.');

            return;
        }

        $lots = Lot::query()
            ->with(['category.parent', 'media'])
            ->get()
            // Alleen kavels met uitsluitend demofoto's, of zonder foto's maar wel buiten de concepten:
            // een concept zonder foto's is van iemand die nog aan het uploaden is.
            ->filter(fn (Lot $lot): bool => $lot->media->isEmpty()
                ? $lot->status !== LotStatus::Draft
                : $lot->media->every(fn (LotMedia $media): bool => DemoPhotos::isDemoPhoto($media->path)));

        foreach ($lots as $lot) {
            DemoPhotos::attach($lot);
        }

        $this->command?->info("Demofoto's gezet bij {$lots->count()} kavels.");
    }
}
