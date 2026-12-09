<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Company;
use App\Support\SellerFeeTier;
use Illuminate\Console\Command;

/**
 * Op 1 januari: elk bedrijf met een tarief op het account krijgt de trede
 * die zijn omzet van het afgelopen jaar draagt. Wie zijn omzet niet haalde,
 * gaat terug naar het tarief dat erbij hoort.
 */
final class ReviewFeeTiers extends Command
{
    protected $signature = 'aucvy:review-fee-tiers';

    protected $description = 'Zet de succesfee van elk bedrijf op de trede van zijn omzet van het afgelopen jaar';

    public function handle(): int
    {
        $reviewed = 0;

        Company::query()
            ->whereNotNull('fee_tier_percentage')
            ->lazyById()
            ->each(function (Company $company) use (&$reviewed): void {
                SellerFeeTier::reviewYear($company);
                $reviewed++;
            });

        $this->info("{$reviewed} bedrijven herzien.");

        return self::SUCCESS;
    }
}
