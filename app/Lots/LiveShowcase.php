<?php

declare(strict_types=1);

namespace App\Lots;

use App\Enums\LotStatus;
use App\Enums\SaleType;
use App\Models\Lot;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Het blok "Nu live" op de home: per tab vijf lopende kavels. De eerste is
 * de uitgelichte kavel, de andere vier staan ernaast. Alleen kavels die nog
 * echt lopen; een veiling die over zijn eindtijd hangt, hoort hier niet.
 */
final class LiveShowcase
{
    /**
     * De tabs op volgorde, met hun naam op het scherm.
     */
    public const array TABS = [
        'soon' => 'Sluit bijna',
        'bids' => 'Meeste biedingen',
        'new' => 'Net binnen',
    ];

    private const int PER_TAB = 5;

    /**
     * De kavels per tab. Een tab zonder kavels staat er niet in.
     *
     * @return array<string, Collection<int, Lot>>
     */
    public function tabs(): array
    {
        // Alleen de id's gaan de cache in, geen modellen (zie FeaturedLots).
        $ids = Cache::remember('home.showcase.ids', 60, fn (): array => $this->ids());

        $lots = Lot::query()
            ->with(['auction', 'media', 'category', 'location'])
            ->whereIn('id', collect($ids)->flatten()->unique()->all())
            ->get()
            ->keyBy('id');

        return collect($ids)
            ->map(fn (array $tabIds): Collection => collect($tabIds)->map(fn (int $id): ?Lot => $lots->get($id))->filter()->values())
            ->filter(fn (Collection $tab): bool => $tab->isNotEmpty())
            ->all();
    }

    /**
     * @return array<string, list<int>>
     */
    private function ids(): array
    {
        $base = fn (): Builder => Lot::query()
            ->whereIn('lots.status', [LotStatus::Live, LotStatus::Closing])
            ->join('auctions', 'auctions.lot_id', '=', 'lots.id')
            ->whereNull('auctions.closed_at')
            ->where('auctions.ends_at', '>', now())
            ->select('lots.id');

        $take = fn (Builder $query): array => $query->limit(self::PER_TAB)->pluck('lots.id')->map(fn ($id): int => (int) $id)->all();

        return [
            'soon' => $take($base()->orderBy('auctions.ends_at')),
            // Alleen veilingen waar al op geboden is; op een afslag of vaste prijs wordt niet geboden.
            'bids' => $take($base()->where('lots.sale_type', SaleType::Auction)->where('auctions.bid_count', '>', 0)->orderByDesc('auctions.bid_count')->orderBy('auctions.ends_at')),
            'new' => $take($base()->orderByDesc('lots.published_at')->orderByDesc('lots.id')),
        ];
    }
}
