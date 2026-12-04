<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\BidStatus;
use App\Enums\LotStatus;
use App\Models\Bid;
use App\Models\Company;
use App\Models\Lot;
use App\Models\Review;
use Illuminate\Database\Eloquent\Collection;

/**
 * Het bewijs in de kop van de home: wat er op dit moment echt op het platform
 * gebeurt. Alleen tellingen uit de database, geen verzonnen referenties. Een
 * cijfer dat nog te klein is om iets te zeggen, blijft weg; zo staat er nooit
 * "2 kavels live" als aanbeveling.
 */
final class PlatformProof
{
    /**
     * Vanaf welk aantal een cijfer getoond wordt.
     */
    private const array MINIMUM = ['lots' => 10, 'bids' => 100, 'sellers' => 5, 'reviews' => 5];

    /**
     * De cijfers voor de kop, op volgorde van tonen.
     *
     * @return list<array{value: string, label: string}>
     */
    public function stats(): array
    {
        $whole = fn (int $number): string => number_format($number, 0, ',', '.');
        $stats = [];

        $lots = Lot::query()->whereIn('status', [LotStatus::Live, LotStatus::Closing])->count();
        if ($lots >= self::MINIMUM['lots']) {
            $stats[] = ['value' => $whole($lots), 'label' => 'kavels nu live'];
        }

        $bids = Bid::query()->where('status', '!=', BidStatus::Rejected)->count();
        if ($bids >= self::MINIMUM['bids']) {
            $stats[] = ['value' => $whole($bids), 'label' => 'biedingen geplaatst'];
        }

        $sellers = Company::query()->whereNotNull('verified_at')->count();
        if ($sellers >= self::MINIMUM['sellers']) {
            $stats[] = ['value' => $whole($sellers), 'label' => 'geverifieerde verkopers'];
        }

        $review = $this->reviews();
        if ($review !== null) {
            $stats[] = ['value' => $review['score'], 'label' => 'uit '.$whole($review['count']).' beoordelingen'];
        }

        return $stats;
    }

    /**
     * Het gemiddelde van de gepubliceerde beoordelingen, zodra er genoeg zijn.
     *
     * @return array{score: string, count: int}|null
     */
    public function reviews(): ?array
    {
        $published = Review::query()->whereNotNull('published_at');
        $count = (clone $published)->count();

        if ($count < self::MINIMUM['reviews']) {
            return null;
        }

        return [
            'score' => number_format((float) $published->avg('rating'), 1, ',', '.'),
            'count' => $count,
        ];
    }

    /**
     * Het laatste geldige bod op een lopende veiling, voor de melding in de kop.
     */
    public function latestBid(): ?Bid
    {
        return $this->latestBids(1)->first();
    }

    /**
     * De laatste geldige biedingen op lopende veilingen, nieuwste eerst, voor de regel onder "Nu live".
     *
     * @return Collection<int, Bid>
     */
    public function latestBids(int $limit = 8): Collection
    {
        return Bid::query()
            ->where('status', '!=', BidStatus::Rejected)
            ->whereHas('auction.lot', fn ($query) => $query->whereIn('status', [LotStatus::Live, LotStatus::Closing]))
            ->with(['auction.lot'])
            ->latest('id')
            ->limit($limit)
            ->get();
    }
}
