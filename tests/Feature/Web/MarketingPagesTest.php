<?php

declare(strict_types=1);

use App\Enums\LotStatus;
use App\Models\Auction;
use App\Models\Category;
use App\Models\Lot;
use App\Models\LotMedia;

/*
| De drie pagina's achter de hoofdnavigatie: categorieën, hoe het werkt en
| zakelijk. Aantallen, termijnen en tarieven komen uit dezelfde bron als de
| code, en nergens staat een belofte die de code niet waarmaakt.
*/

it('toont het categorie-overzicht met subcategorieën en het aantal zichtbare kavels', function () {
    $root = Category::factory()->create(['name' => 'Horeca & keuken']);
    $child = Category::factory()->create(['name' => 'Koeling & vriescellen', 'parent_id' => $root->id]);
    Lot::factory()->live()->create(['category_id' => $child->id]);
    Lot::factory()->live()->create(['category_id' => $root->id]);
    Lot::factory()->create(['category_id' => $root->id]);

    $this->get('/categorieen')
        ->assertOk()
        ->assertSee('Horeca &amp; keuken', escape: false)
        ->assertSee('Koeling &amp; vriescellen', escape: false)
        ->assertSee('2 kavels')
        ->assertSee(route('lots.category', $child), escape: false);
});

it('telt op het overzicht alleen kavels die nu te koop staan, net als de lijst erachter', function () {
    $root = Category::factory()->create(['name' => 'Bouw & materieel']);
    Lot::factory()->live()->create(['category_id' => $root->id]);
    Lot::factory()->create(['category_id' => $root->id, 'status' => LotStatus::Sold]);

    $this->get('/categorieen')
        ->assertOk()
        ->assertSee('1 kavel')
        ->assertDontSee('2 kavels');
});

it('geeft een categorie een eigen kop met het kruimelpad en de subcategorieën als chips', function () {
    $root = Category::factory()->create(['name' => 'Horeca & keuken']);
    $child = Category::factory()->create(['name' => 'Complete keukens', 'parent_id' => $root->id]);
    Lot::factory()->live()->create(['category_id' => $child->id]);

    $this->get(route('lots.category', $root))
        ->assertOk()
        ->assertSee('<span class="g">keuken.</span>', escape: false)
        ->assertSee('Complete keukens van geverifieerde verkopers.')
        ->assertSee(route('categories.index'), escape: false)
        ->assertSee(route('lots.category', $child), escape: false)
        ->assertSee('Slim bieden.')
        // In het menu hoort de pagina bij Categorieën.
        ->assertSee('<a href="'.route('categories.index').'" class="is-on" aria-current="page">Categorieën</a>', escape: false);

    // Een subcategorie wijst in het kruimelpad terug naar de hoofdcategorie.
    $this->get(route('lots.category', $child))
        ->assertOk()
        ->assertSee('<a href="'.route('lots.category', $root).'">Horeca &amp; keuken</a>', escape: false);
});

it('legt uit hoe het werkt, met termijnen en tarieven uit dezelfde bron als de code', function () {
    $this->get('/hoe-het-werkt')
        ->assertOk()
        ->assertSee('Het verhaal van één heftruck')
        ->assertSee('Deel 1 · Het bedrijf dat verkoopt')
        ->assertSee('Deel 2 · Het bedrijf dat koopt')
        ->assertSee('binnen '.config('aucvy.orders.payment_deadline_hours').' uur')
        ->assertSee('Je meldt binnen '.config('aucvy.orders.dispute_window_hours').' uur')
        ->assertSee('Verkoper reageert binnen '.config('aucvy.orders.seller_response_hours').' uur')
        // De oude ankers blijven werken: de voettekst en andere pagina's linken ernaar.
        ->assertSee('id="kopen"', escape: false)
        ->assertSee('id="reis"', escape: false)
        ->assertSee('id="vormen"', escape: false)
        // Geen losse percentages: de tarieven staan op de prijzenpagina, uit de staffel.
        ->assertSee(route('pricing'), escape: false)
        ->assertDontSee('7,5%');
});

it('toont de zakelijke pagina met het team en de tarieven', function () {
    $this->get('/zakelijk')
        ->assertOk()
        ->assertSee('Een verkoopteam dat')
        ->assertSee('nooit slaapt.')
        ->assertSee('Lex')
        ->assertSee('Liquidatie')
        // Geen losse percentages meer: de tarieven staan op de prijzenpagina, uit de staffel.
        ->assertSee('Alleen betalen')
        ->assertSee(route('pricing'), escape: false)
        ->assertSee('Opkoper, zelf adverteren of veilen?')
        ->assertSee(route('register', ['soort' => 'zakelijk']), escape: false);
});

it('claimt nergens escrow of garantie', function (string $url) {
    $this->get($url)->assertOk()->assertDontSee('escrow')->assertDontSee('gegarandeerd');
})->with(['/categorieen', '/hoe-het-werkt', '/zakelijk']);

it('zet rechts in de kop zwevende kaarten in plaats van het Ivy-voorbeeld', function (string $url) {
    Category::factory()->create(['name' => 'Horeca & keuken']);

    $this->get($url)
        ->assertOk()
        ->assertSee('class="d-floats" aria-hidden="true"', escape: false)
        ->assertDontSee('class="d-hero-ivy', escape: false);
})->with(['/veilingen', '/direct-kopen', '/categorieen', '/hoe-het-werkt', '/zakelijk', '/prijzen', '/zekerheid', '/verkooproute', '/faq', '/contact']);

it('toont op de veilingen een echte kavel uit de lijst in de zwevende kaarten', function () {
    $lot = Lot::factory()->live()->create(['title' => 'Koelcel 3 bij 2 meter']);
    Auction::factory()->create(['lot_id' => $lot->id, 'ends_at' => now()->addDay()]);
    LotMedia::factory()->create(['lot_id' => $lot->id]);

    $this->get('/veilingen')
        ->assertOk()
        ->assertSee('<span class="d-fc-t is-clamp">Koelcel 3 bij 2 meter</span>', escape: false);
});

it('linkt de hoofdnavigatie naar de drie pagina\'s', function () {
    $this->get('/veilingen')
        ->assertOk()
        ->assertSee(route('categories.index'), escape: false)
        ->assertSee(route('how-it-works'), escape: false)
        ->assertSee(route('business'), escape: false);
});

it('toont de categorieën als kaarten met de subcategorieën als links, en het blok Nu live van de home', function () {
    $root = Category::factory()->create(['name' => 'Horeca & keuken']);
    $child = Category::factory()->create(['name' => 'Complete keukens', 'parent_id' => $root->id]);
    $lot = Lot::factory()->live()->create(['category_id' => $child->id, 'title' => 'Complete designkeuken']);
    Auction::factory()->create(['lot_id' => $lot->id, 'ends_at' => now()->addDay()]);

    $this->get('/categorieen')
        ->assertOk()
        ->assertSee('class="d-lots-sheet d-cats-sheet"', escape: false)
        ->assertSee('class="d-cat-card"', escape: false)
        ->assertSee('<li><a href="'.route('lots.category', $child).'">Complete keukens</a></li>', escape: false)
        ->assertSee('Niet gevonden wat je zoekt?')
        // Hetzelfde blok als op de home, met de lopende kavel uitgelicht.
        ->assertSee('Dit gaat nu onder de hamer.')
        ->assertSee('<strong class="title">Complete designkeuken</strong>', escape: false);
});

it('vertelt het verhaal in twee delen met aanklikbare stappen, zonder de lijst van wat er nog ontbreekt', function () {
    $response = $this->get('/hoe-het-werkt')->assertOk();

    $response
        ->assertSee('class="d-lots-sheet d-hw-sheet"', escape: false)
        // Zes stappen voor wie verkoopt, vier voor wie koopt, elk met wie wat doet.
        ->assertSee('x-data="homeRoute(6)"', escape: false)
        ->assertSee('x-data="homeRoute(4)"', escape: false)
        ->assertSee('Jij doet')
        ->assertSee('Aucvy doet')
        ->assertSee('Verkopen op Aucvy is alleen voor bedrijven.')
        ->assertSee('Uitkomst met motivering')
        ->assertDontSee('Waar we nog aan werken');

    expect(substr_count($response->getContent(), 'class="d-route-pair"'))->toBe(10);
});

it('zet de pagina\'s uit de voettekst op het witte vel van de home', function (string $url, string $sheet) {
    $this->get($url)
        ->assertOk()
        ->assertSee('class="d-lots-sheet '.$sheet.'"', escape: false);
})->with([
    'verkooproute' => ['/verkooproute', 'd-route-sheet'],
    'veelgestelde vragen' => ['/faq', 'd-faq-sheet'],
    'blog' => ['/blog', 'd-blog-sheet'],
    'contact' => ['/contact', 'd-contact-sheet'],
    'voorwaarden' => ['/voorwaarden', 'd-legal-sheet'],
    'privacy' => ['/privacy', 'd-legal-sheet'],
    'cookies' => ['/cookies', 'd-legal-sheet'],
]);

it('laat de veelgestelde vragen doorzoeken en per onderwerp kiezen, met alle vragen ook zonder JavaScript', function () {
    $response = $this->get('/faq')->assertOk();

    $response
        ->assertSee('x-model.debounce.150ms="q"', escape: false)
        ->assertSee('Staat je vraag er niet bij?')
        ->assertSee('Wat is de borg?');

    expect(substr_count($response->getContent(), 'class="d-faq-item"'))->toBe(24);
});
