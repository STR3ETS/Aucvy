<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Kostenopbouw
|--------------------------------------------------------------------------
|
| De regels zoals ze in het CostBreakdown-component verschijnen: op de
| kavelpagina vóór het bieden, bij koop-direct, en op de order.
|
*/

return [

    'lines' => [
        'hammer' => 'Bod',
        'hammer_inclusive' => 'Bod incl. btw',
        'buyer_premium' => 'Opgeld',
        'admin_fee' => 'Administratiekosten',
        'transport' => 'Transport',
        'vat' => 'Btw :rate%',
        'margin' => 'Btw',
        'fee' => 'Succesfee :rate%',
        'payout' => 'Uitbetaling',
        'total' => 'Totaal',
    ],

    'notes' => [
        'admin_fee' => 'Per bestelling, voor de factuur en de afhandeling; exclusief btw.',
        'admin_fee_inclusive' => 'Per bestelling, voor de factuur en de afhandeling.',
        'hammer_inclusive' => ':hammer + :vat btw',
        'vat_included' => 'waarvan :vat btw',
        // Zichtbaar maken dát er een margeregeling geldt is geen detail: het
        // scheelt een zakelijke koper 21% die hij niet kan terugvorderen.
        'margin' => 'Margeregeling - btw niet verrekenbaar',
        'pickup' => 'Zelf ophalen',
        'estimate' => 'Indicatie - definitief na bevestiging',
        'transport_unknown' => 'Transportprijs nog niet bekend',
    ],

];
