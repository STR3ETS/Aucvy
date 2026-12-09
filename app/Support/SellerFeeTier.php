<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\AuditLog;
use App\Models\Company;

/**
 * Het tarief uit de staffel dat op het account staat. Gaat de omzet over
 * een grens, dan zakt het direct, bij de betaling die de grens passeert.
 * Zakt de omzet later weer, dan houdt het bedrijf zijn tarief tot 1 januari;
 * dan zet de jaarlijkse herziening het op de trede die de omzet van het
 * afgelopen jaar draagt, omhoog of omlaag.
 */
final class SellerFeeTier
{
    /**
     * Na een betaalde verkoop: alleen omlaag, nooit omhoog.
     */
    public static function lowerAfterSale(Company $company): void
    {
        $earned = PlatformFacts::tierFor(PlatformFacts::revenueCentsFor($company))['percent'];
        $held = $company->fee_tier_percentage === null ? null : (float) $company->fee_tier_percentage;

        if ($held === null || $earned < $held) {
            self::store($company, $held, $earned, 'sale');
        }
    }

    /**
     * De jaarlijkse herziening: het tarief volgt de omzet van de afgelopen
     * twaalf maanden, ook als dat een hoger tarief is.
     */
    public static function reviewYear(Company $company): void
    {
        $earned = PlatformFacts::tierFor(PlatformFacts::revenueCentsFor($company))['percent'];
        $held = $company->fee_tier_percentage === null ? null : (float) $company->fee_tier_percentage;

        if ($held !== $earned) {
            self::store($company, $held, $earned, 'yearly_review');
        }
    }

    private static function store(Company $company, ?float $from, float $to, string $reason): void
    {
        $company->forceFill(['fee_tier_percentage' => $to])->saveQuietly();

        AuditLog::create([
            'actor_id' => null,
            'action' => 'company.fee_tier',
            'subject_type' => $company->getMorphClass(),
            'subject_id' => $company->id,
            'before' => ['fee_tier_percentage' => $from],
            'after' => ['fee_tier_percentage' => $to, 'reason' => $reason],
            'created_at' => now(),
        ]);
    }
}
