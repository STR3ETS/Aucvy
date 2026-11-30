<?php

declare(strict_types=1);

use App\Enums\ValueConfidence;
use App\Models\Auction;
use App\Models\Lot;
use App\Models\User;

/*
| De home in ontwerp D ("Word zelf veilingmeester") en het brandbook dat
| daaruit is afgeleid. De home toont echte kavels, elk product één keer, met
| links naar de echte pagina's; het brandbook is voor intern gebruik.
*/

function showcaseLot(string $title): Lot
{
    $lot = Lot::factory()->live()->create(['title' => $title, 'value_min_cents' => 70_000, 'value_max_cents' => 105_000, 'value_confidence' => ValueConfidence::Medium]);

    Auction::factory()->create([
        'lot_id' => $lot->id,
        'start_price_cents' => 89_000,
        'current_price_cents' => 89_000,
    ]);

    return $lot;
}

it('toont de echte kavels op de home, elk product één keer', function () {
    $first = showcaseLot('Koelvitrine met twee glazen deuren');
    $second = showcaseLot('Koelvitrine met twee glazen deuren');

    $response = $this->get('/')->assertOk()->assertViewIs('home-d');

    expect(str_contains($response->getContent(), route('lots.show', $first)) xor str_contains($response->getContent(), route('lots.show', $second)))->toBeTrue();

    $response->assertSee('Opgeld € 0')
        ->assertSee('Waarde-indicatie van Atlas');

    expect(substr_count($response->getContent(), '<b class="t">Koelvitrine met twee glazen deuren</b>'))->toBe(1);
});

it('linkt de knoppen en de voettekst naar de echte pagina\'s', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('href="'.route('sell').'"', escape: false)
        ->assertSee('href="'.route('lots.index').'"', escape: false)
        ->assertSee('href="'.route('legal.privacy').'"', escape: false)
        ->assertSee('action="'.route('lots.index').'"', escape: false)
        ->assertSee('<title>Aucvy: word zelf veilingmeester, zonder opgeld</title>', escape: false)
        ->assertSee('"@type":"FAQPage"', escape: false);
});

it('wijst een ingelogde bezoeker naar het dashboard in plaats van naar inloggen', function () {
    $this->actingAs(User::factory()->create())
        ->get('/')
        ->assertOk()
        ->assertSee('href="'.route('dashboard').'"', escape: false)
        ->assertSee('href="'.route('account.settings').'"', escape: false)
        ->assertDontSee('href="'.route('login').'"', escape: false);
});

it('laat de eerdere ontwerpen bereikbaar via de url', function () {
    $this->get('/?variant=c')->assertOk()->assertViewIs('home-c');
});

it('toont het brandbook, buiten de zoekmachines', function () {
    $this->get(route('brandbook'))
        ->assertOk()
        ->assertSee('Zo ziet Aucvy eruit.')
        ->assertSee('#2f6bff')
        ->assertSee('Naar het dashboard')
        ->assertSee('noindex', escape: false);
});
