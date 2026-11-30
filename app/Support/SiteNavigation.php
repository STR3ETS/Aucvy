<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Het hoofdmenu van de website. De home en de publieke layout tonen dezelfde
 * zes pagina's, uit deze ene lijst, zodat ze nooit uit elkaar lopen.
 */
final class SiteNavigation
{
    /**
     * De menu-items met de routes waarop elk item de actieve staat krijgt.
     *
     * @return list<array{url: string, label: string, isActive: bool}>
     */
    public static function items(): array
    {
        $items = [
            [route('lots.index'), 'Veilingen', ['lots.*']],
            // Een categoriepagina hoort bij Categorieën, niet bij Veilingen.
            [route('categories.index'), 'Categorieën', ['categories.*', 'lots.category']],
            [route('how-it-works'), 'Hoe het werkt', ['how-it-works', 'selling.guide', 'faq']],
            [route('business'), 'Zakelijk', ['business']],
            [route('pricing'), 'Prijzen', ['pricing']],
            [route('assurance'), 'Zekerheid', ['assurance']],
        ];

        return array_map(fn (array $item): array => [
            'url' => $item[0],
            'label' => $item[1],
            'isActive' => request()->routeIs(...$item[2])
                && ! ($item[1] === 'Veilingen' && request()->routeIs('lots.category')),
        ], $items);
    }
}
