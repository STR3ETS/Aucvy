<?php

declare(strict_types=1);

namespace App\Lots;

/**
 * De looptijd van een kavel die los live gaat. Eén object staat minstens
 * zeven dagen live, een partij of inventaris minstens veertien: korter
 * haalt te weinig bieders binnen. De funnel toont alleen deze keuzes en
 * GoLive trekt een te korte looptijd alsnog op naar het minimum.
 */
final class Duration
{
    /** De keuzes in de funnel, in dagen. */
    public const array CHOICES = [7, 14, 21, 30];

    public const int MAXIMUM_DAYS = 30;

    public static function minimumDaysFor(?string $scope): int
    {
        return in_array($scope, ['multiple', 'inventory'], true) ? 14 : 7;
    }

    /**
     * De keuzes per soort aanbod, voor de funnel.
     *
     * @return array{single: list<int>, multiple: list<int>, inventory: list<int>}
     */
    public static function choicesByScope(): array
    {
        $choicesFor = fn (string $scope): array => array_values(array_filter(
            self::CHOICES,
            fn (int $days): bool => $days >= self::minimumDaysFor($scope),
        ));

        return [
            'single' => $choicesFor('single'),
            'multiple' => $choicesFor('multiple'),
            'inventory' => $choicesFor('inventory'),
        ];
    }

    /** De gekozen looptijd, binnen het minimum voor de soort en het maximum. */
    public static function daysFor(?int $chosenDays, ?string $scope): int
    {
        $minimumDays = self::minimumDaysFor($scope);

        return max($minimumDays, min(self::MAXIMUM_DAYS, $chosenDays ?? $minimumDays));
    }
}
