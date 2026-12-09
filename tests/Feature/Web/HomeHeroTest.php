<?php

declare(strict_types=1);

use App\Lots\LiveShowcase;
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

beforeEach(function () {
    Cache::forget('home.featured.ids');
    Cache::forget('home.showcase.ids');
});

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
        // De belangrijkste belofte staat er als eigen kaart naast.
        ->assertSee('€ 0 <small>opgeld</small>', escape: false)
        ->assertDontSee('<span class="d-fc-pill">Voorbeeld</span>', escape: false);
});

it('toont zonder lopende kavel een voorbeeld, met dezelfde kaart over het opgeld', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('class="d-floats d-home-floats"', escape: false)
        ->assertSee('<span class="d-fc-pill">Voorbeeld</span>', escape: false)
        ->assertSee('€ 0 <small>opgeld</small>', escape: false)
        ->assertSee('Er komt geen percentage bovenop je bod.')
        ->assertSee('Geverifieerde verkopers');
});

/*
| Het blok "Nu live": per tab een uitgelichte kavel met vier ernaast, en de
| regel met de laatste biedingen. Alleen kavels die nog echt lopen.
*/

function homeLiveLot(string $title, array $auction = [], array $lot = []): Lot
{
    $lot = Lot::factory()->live()->create(['title' => $title, ...$lot]);
    Auction::factory()->create(['lot_id' => $lot->id, 'ends_at' => now()->addDays(3), ...$auction]);

    return $lot;
}

it('vult de tabs met wat bijna sluit, waar het meest op geboden is en wat net binnen is', function () {
    homeLiveLot('Sluit als eerste', ['ends_at' => now()->addHour()]);
    homeLiveLot('Meeste biedingen', ['ends_at' => now()->addDays(2), 'bid_count' => 9]);
    homeLiveLot('Net binnen', ['ends_at' => now()->addDays(5)], ['published_at' => now()]);
    // Een veiling die over zijn eindtijd hangt, hoort er niet bij.
    homeLiveLot('Al verlopen', ['ends_at' => now()->subMinute(), 'bid_count' => 30]);

    $tabs = app(LiveShowcase::class)->tabs();

    expect(array_keys($tabs))->toBe(['soon', 'bids', 'new'])
        ->and($tabs['soon']->first()->title)->toBe('Sluit als eerste')
        ->and($tabs['bids']->pluck('title')->all())->toBe(['Meeste biedingen'])
        ->and($tabs['new']->first()->title)->toBe('Net binnen')
        ->and(collect($tabs)->flatten()->pluck('title'))->not->toContain('Al verlopen');

    $this->get('/')
        ->assertOk()
        ->assertSee('Sluit bijna')
        ->assertSee('Meeste biedingen')
        ->assertSee('<strong class="title">Sluit als eerste</strong>', escape: false)
        ->assertSee('class="d-live-spot"', escape: false)
        ->assertSee('class="d-live-row"', escape: false);
});

it('toont hooguit vijf kavels per tab en laat een lege tab weg', function () {
    foreach (range(1, 7) as $number) {
        homeLiveLot('Kavel '.$number, ['ends_at' => now()->addHours($number)]);
    }

    $tabs = app(LiveShowcase::class)->tabs();

    // Niemand heeft geboden, dus de tab "Meeste biedingen" bestaat niet.
    expect(array_keys($tabs))->toBe(['soon', 'new'])
        ->and($tabs['soon'])->toHaveCount(5)
        ->and($tabs['soon']->first()->title)->toBe('Kavel 1');
});

it('toont de laatste biedingen pas als er genoeg zijn', function () {
    $lot = homeLiveLot('Minigraafmachine Kubota KX019-4');

    // Elk bod heeft binnen een veiling een eigen volgnummer.
    Bid::factory()->count(3)->sequence(fn ($sequence): array => ['sequence' => $sequence->index + 1])->create(['auction_id' => $lot->auction->id]);
    $this->get('/')->assertOk()->assertDontSee('Laatste biedingen');

    Bid::factory()->create(['auction_id' => $lot->auction->id, 'amount_cents' => 735_000, 'sequence' => 4]);
    $this->get('/')
        ->assertOk()
        ->assertSee('Laatste biedingen')
        ->assertSee('<b>€ 7.350</b> op Minigraafmachine Kubota KX019-4', escape: false);
});

it('zegt het eerlijk als er niets loopt', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Er loopt op dit moment niets')
        ->assertDontSee('id="live-tab-', escape: false)
        ->assertSee('Alle veilingen bekijken');
});

it('toont de route in vijf aanklikbare stappen, elk met zijn clip of de verkoopvormen', function () {
    $response = $this->get('/')->assertOk();

    $response
        ->assertSee('x-data="homeRoute(5)"', escape: false)
        ->assertSee('Jij een foto.')
        ->assertSee('Ivy herkent, Nova schrijft')
        ->assertSee('Stap 5 van 5')
        // Vier stappen hebben een clip uit het heftruckverhaal; bij de keuze staan de drie verkoopvormen.
        ->assertSee('videos/verhaal/verkoop-1.mp4', escape: false)
        ->assertSee('videos/verhaal/verkoop-6.mp4', escape: false)
        ->assertSee('De prijs daalt tot iemand afmijnt.');

    expect(substr_count($response->getContent(), 'aria-controls="reis-scene-'))->toBe(5)
        ->and(substr_count($response->getContent(), '<video data-step='))->toBe(4);
});

it('toont het team als cirkel om Aucvy: zes gezichten om aan te klikken, elk met zijn uitleg', function () {
    $response = $this->get('/')->assertOk();

    $response
        ->assertSee('x-data="homeBrain(6)"', escape: false)
        ->assertSee('Een verkoopteam dat nooit slaapt.')
        ->assertSee('<strong>Aucvy</strong>', escape: false)
        ->assertSee('Coördinator')
        ->assertSee(route('business'), escape: false);

    foreach (['Ivy: Coördinator', 'Atlas: Waarde', 'Nova: Advertentie', 'Finn: Prijs', 'Flow: Transport', 'Lex: Documenten'] as $label) {
        $response->assertSee('aria-label="'.$label.'"', escape: false);
    }

    // Elk voorbeeld staat er als voorbeeld bij, niet als belofte.
    expect(substr_count($response->getContent(), '<span>Bijvoorbeeld</span>'))->toBe(6)
        ->and(substr_count($response->getContent(), 'class="d-brain-spoke"'))->toBe(6);
});

it('vergelijkt de drie routes per vraag, met ook bij Aucvy een minpunt', function (string $url) {
    $response = $this->get($url)->assertOk();

    $response
        ->assertSee('Opkoper, zelf adverteren of veilen?')
        ->assertSee('Past bij: één of twee items')
        ->assertSee('Onze route')
        ->assertSee('Reken op een looptijd')
        ->assertSee('Heb je morgen de sleutel nodig?');

    // Drie routes maal vijf vragen, elk met de vraag erbij voor telefoon en schermlezer.
    expect(substr_count($response->getContent(), 'class="d-cmp-q"'))->toBe(15)
        ->and(substr_count($response->getContent(), 'Nadeel:'))->toBe(7);
})->with(['/', '/zakelijk']);

it('toont de afspraken als tijdlijn, met de termijnen uit de instellingen', function () {
    config()->set('aucvy.orders.payment_deadline_hours', 36);
    config()->set('aucvy.orders.dispute_window_hours', 60);
    config()->set('aucvy.orders.seller_response_hours', 96);

    $this->get('/')
        ->assertOk()
        ->assertSeeInOrder(['Bij het bieden', '€ 0', 'Na de hamerslag', '36 u', 'Na levering', '60 u', 'Bij een melding', '96 u'])
        ->assertSee(route('assurance'), escape: false);
});

it('toont zekerheid als zes tegels met bewijs, zonder de lijst van wat er nog ontbreekt', function () {
    config()->set('aucvy.orders.payout_hold_hours', 72);

    $response = $this->get('/')->assertOk();

    $response
        ->assertSee('Wat er geregeld is.')
        ->assertSee('Geverifieerde verkopers')
        ->assertSee('Reviews en de Trust Index')
        ->assertSee('<b>72 u</b>', escape: false)
        // Wat er nog niet is, staat op de pagina Zekerheid en niet meer op de home.
        ->assertDontSee('Waar we nog aan werken')
        ->assertDontSee('En wat nog niet.')
        ->assertDontSee('escrow');

    expect(substr_count($response->getContent(), 'class="d-sure-tile'))->toBe(6);
});

it('toont de vragen per groep achter een schakelaar, met Ivy voor wat er niet bij staat', function () {
    $response = $this->get('/')->assertOk();

    $response
        ->assertSee('Vragen die we vaak krijgen')
        ->assertSee('Staat je vraag er niet bij?')
        ->assertSee('Wat kost kopen op Aucvy?')
        ->assertSee('Wat kost verkopen?')
        ->assertSee(route('faq'), escape: false);

    // Twee groepen van drie vragen; per groep staat de eerste open.
    expect(substr_count($response->getContent(), 'class="d-faq-item"'))->toBe(6)
        ->and(substr_count($response->getContent(), 'name="home-faq-0"'))->toBe(3)
        ->and(substr_count($response->getContent(), ' open >'))->toBe(2);
});

it('opent het menu op een telefoon als vol scherm, met de hoofdlinks, het account en Kavel plaatsen', function () {
    $this->get('/veilingen')
        ->assertOk()
        ->assertSee('class="menu-full"', escape: false)
        ->assertSee('aria-label="Menu sluiten"', escape: false)
        ->assertSee('class="menu-full-nav"', escape: false)
        // Het oude uitklapmenu is er in dit thema niet meer.
        ->assertDontSee('class="mobile-menu"', escape: false);
});

it('toont de veilingen in de stijl van de home: het vel met zoeken en snelfilters, de tijdlijn en de blauwe band', function () {
    $lot = Lot::factory()->live()->create(['title' => 'Koelcel 3 bij 2 meter']);
    Auction::factory()->create(['lot_id' => $lot->id, 'ends_at' => now()->addDay()]);

    $this->get('/veilingen')
        ->assertOk()
        ->assertSee('class="d-lots-sheet"', escape: false)
        ->assertSee('class="d-lots-search"', escape: false)
        ->assertSee('aria-label="Snelfilters"', escape: false)
        ->assertSee('Koelcel 3 bij 2 meter')
        // Dezelfde banden als op de home, in plaats van de oude.
        ->assertSee('Bij het bieden')
        ->assertSee('Ivy en haar team staan klaar')
        ->assertDontSee('class="d-facts-band"', escape: false)
        ->assertDontSee('class="cta-band"', escape: false);
});
