<?php

declare(strict_types=1);

use App\Models\Auction;
use App\Models\Bid;
use App\Models\Lot;
use App\Models\LotMedia;
use App\Models\Review;
use App\Support\PlatformProof;
use Illuminate\Support\Facades\Cache;

/*
| De kop van de home: het bewijs onder de zoekbalk zijn echte tellingen, en
| rechts staat de handel van dit moment. Een cijfer dat nog te klein is om
| iets te zeggen, staat er niet.
*/

beforeEach(fn () => Cache::forget('home.featured.ids'));

it('laat een cijfer weg zolang het te klein is om iets te zeggen', function () {
    Lot::factory()->live()->count(3)->create();
    Review::factory()->count(2)->create();

    expect(app(PlatformProof::class)->stats())->toBe([])
        ->and(app(PlatformProof::class)->reviews())->toBeNull();

    $this->get('/')->assertOk()->assertDontSee('class="d-home-proof"', escape: false);
});

it('toont de echte tellingen zodra ze iets zeggen', function () {
    Lot::factory()->live()->count(12)->create();
    Lot::factory()->create();
    Review::factory()->count(4)->create(['rating' => 5]);
    Review::factory()->count(2)->create(['rating' => 4]);
    // Een tegengehouden beoordeling telt niet mee.
    Review::factory()->create(['rating' => 1, 'published_at' => null]);

    // De beoordelingen brengen hun eigen verkopers mee; het gaat hier om de kavels en het gemiddelde.
    expect(collect(app(PlatformProof::class)->stats())->pluck('value', 'label')->all())->toMatchArray([
        'kavels nu live' => '12',
        'uit 6 beoordelingen' => '4,7',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('class="d-home-proof"', escape: false)
        ->assertSee('kavels nu live')
        ->assertSee('uit 6 beoordelingen');
});

it('toont rechts in de kop een lopende kavel met het laatste bod', function () {
    $lot = Lot::factory()->live()->create(['title' => 'Minigraafmachine Kubota KX019-4']);
    $auction = Auction::factory()->create(['lot_id' => $lot->id, 'current_price_cents' => 611_000, 'ends_at' => now()->addDays(2)]);
    LotMedia::factory()->create(['lot_id' => $lot->id]);
    Bid::factory()->create(['auction_id' => $auction->id, 'amount_cents' => 611_000, 'placed_at' => now()->subMinute()]);

    $this->get('/')
        ->assertOk()
        ->assertSee('class="d-floats d-home-floats"', escape: false)
        ->assertSee('<span class="d-fc-t is-clamp">Minigraafmachine Kubota KX019-4</span>', escape: false)
        ->assertSee('Nieuw bod,')
        ->assertDontSee('d-home-hero-photo', escape: false);
});

it('valt terug op de foto als er niets loopt', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('d-home-hero-photo', escape: false)
        ->assertDontSee('d-home-floats', escape: false);
});
