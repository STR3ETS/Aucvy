<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\HasLabel;

/**
 * De drie verkoopvormen. Bouwvolgorde uit hfst. 13.3: eerst `Auction` volledig
 * af inclusief alle states, pas daarna `Dutch`, pas daarna `BuyNow`.
 * Drie halve verkoopvormen is erger dan één hele.
 */
enum SaleType: string
{
    use HasLabel;

    case Auction = 'auction';
    case Dutch = 'dutch';
    case BuyNow = 'buy_now';

    /**
     * De prijsvelden in het concept die bij deze vorm horen. Een veiling kan
     * naast het bieden een koop-directprijs hebben; die vervalt zodra er tot
     * aan of boven geboden is.
     *
     * @return list<string>
     */
    public function priceFields(): array
    {
        return match ($this) {
            self::Auction => ['start_price_cents', 'reserve_price_cents', 'buy_now_price_cents'],
            self::Dutch => ['dutch_start_cents', 'dutch_floor_cents', 'dutch_step_cents', 'dutch_interval_s'],
            self::BuyNow => ['buy_now_price_cents'],
        };
    }

    /**
     * Haalt de prijzen van de andere vormen uit het concept. Wie eerst Koop
     * direct invult en daarna Afslag kiest, houdt die vaste prijs in het
     * concept staan; zonder deze stap kreeg de afslag stilletjes een
     * koop-directknop, of werd hij geweigerd op een prijs die de verkoper
     * niet meer ziet.
     *
     * @param  array<string, mixed>  $meta
     * @return array<string, mixed>
     */
    public function ownPricesOnly(array $meta): array
    {
        foreach (self::cases() as $saleType) {
            foreach (array_diff($saleType->priceFields(), $this->priceFields()) as $field) {
                unset($meta[$field]);
            }
        }

        return $meta;
    }
}
