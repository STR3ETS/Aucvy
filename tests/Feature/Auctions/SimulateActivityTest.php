<?php

declare(strict_types=1);

use App\Auctions\Support\DutchPriceCalculator;
use App\Console\Commands\SimulateActivity;
use App\Enums\SaleType;
use App\Models\Auction;
use App\Models\Lot;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use App\Support\DemoPhotos;
use Carbon\CarbonImmutable;
use Database\Seeders\CategorySeeder;

/*
| De demosimulator: biedt via de echte biedmotor en laat kijkers ademen.
| Eén beurt (--once) moet dus een geldig bod en een kijkersaantal opleveren.
*/

it('plaatst in een beurt een geldig bod via de echte motor', function () {
    $lot = Lot::factory()->live()->create(['value_max_cents' => 1_000_000]);
    $auction = Auction::factory()->create([
        'lot_id' => $lot->id,
        'start_price_cents' => 100_000,
        'current_price_cents' => 100_000,
    ]);

    $this->artisan('aucvy:simulate', ['--once' => true])->assertSuccessful();

    $auction->refresh();

    expect($auction->bid_count)->toBe(1)
        ->and($auction->current_price_cents)->toBeGreaterThanOrEqual(100_000);

    $this->getJson("/api/auctions/{$auction->id}/state")
        ->assertJsonPath('bid_count', 1)
        ->assertJson(fn ($json) => $json->where('watching_now', fn ($count) => $count >= 2)->etc());
});

it('plaatst met --publish een nieuwe kavel met verkooproute', function () {
    $this->seed(CategorySeeder::class);

    $before = Lot::query()->count();

    $this->artisan('aucvy:simulate', ['--once' => true, '--publish' => true])->assertSuccessful();

    $lot = Lot::query()->latest('id')->first();

    expect(Lot::query()->count())->toBe($before + 1)
        ->and($lot->status->isPublic())->toBeTrue()
        ->and($lot->hasValueEstimate())->toBeTrue()
        ->and($lot->auction()->exists())->toBeTrue()
        // Met foto's die bij de titel passen, niet met een lege plaatshouder.
        ->and($lot->media()->count())->toBeGreaterThanOrEqual(1)
        ->and($lot->media()->first()->path)->toStartWith('https://images.pexels.com/');
});

it('stopt met bieden boven het prijsplafond', function () {
    $lot = Lot::factory()->live()->create(['value_max_cents' => 100_000]);
    Auction::factory()->create([
        'lot_id' => $lot->id,
        'start_price_cents' => 100_000,
        // Al boven anderhalf keer de bovenkant van de indicatie.
        'current_price_cents' => 200_000,
    ]);

    $this->artisan('aucvy:simulate', ['--once' => true])
        ->expectsOutputToContain('Geen veiling')
        ->assertSuccessful();
});

it('heeft voor elk product in de catalogus een foto die bij de titel past', function () {
    $catalogue = (fn (): array => $this->catalogue())->call(new SimulateActivity);

    $withoutPhoto = collect($catalogue)->pluck('title')->reject(function (string $title): bool {
        foreach (DemoPhotos::BY_TITLE as [$pattern]) {
            if (preg_match($pattern, mb_strtolower($title))) {
                return true;
            }
        }

        return false;
    });

    expect($withoutPhoto->all())->toBe([])
        ->and(count($catalogue))->toBeGreaterThanOrEqual(40);
});

it('verdeelt met --spread dubbele demokavels over producten met een vergelijkbare waarde', function () {
    $this->seed(CategorySeeder::class);
    $this->artisan('aucvy:simulate', ['--spread' => true])->assertSuccessful();
    $bot = User::query()->where('email', 'sim1@aucvy.test')->firstOrFail();

    $lots = collect(range(1, 6))->map(fn (): Lot => Lot::factory()->live()->create([
        'seller_id' => $bot->id,
        'title' => 'Trilplaat Wacker Neuson DPU 4545',
        'value_min_cents' => 180_000,
        'value_max_cents' => 290_000,
    ]));

    $this->artisan('aucvy:simulate', ['--spread' => true])
        ->expectsOutputToContain('demokavels verdeeld')
        ->assertSuccessful();

    $titles = $lots->map(fn (Lot $lot): string => $lot->fresh()->title);

    expect($titles->filter(fn (string $title): bool => $title === 'Trilplaat Wacker Neuson DPU 4545')->count())->toBe(2)
        ->and($titles->unique()->count())->toBeGreaterThanOrEqual(4)
        ->and($lots->last()->fresh()->media()->first()->path)->toStartWith('https://images.pexels.com/');
});

it('haalt met --purge alleen de kavels van de simulatiebieders weg, ook met een bestelling', function () {
    $this->artisan('aucvy:simulate', ['--spread' => true])->assertSuccessful();
    $bot = User::query()->where('email', 'sim1@aucvy.test')->firstOrFail();

    $botLot = Lot::factory()->live()->create(['seller_id' => $bot->id]);
    $botAuction = Auction::factory()->create(['lot_id' => $botLot->id]);
    // Een demokavel van een eerdere opruiming: weg, maar zijn veiling stond nog open.
    $earlierLot = Lot::factory()->live()->create(['seller_id' => $bot->id]);
    $earlierAuction = Auction::factory()->create(['lot_id' => $earlierLot->id, 'ends_at' => now()->subHour()]);
    $earlierLot->delete();
    $soldLot = Lot::factory()->create(['seller_id' => $bot->id]);
    $order = Order::factory()->create(['lot_id' => $soldLot->id]);
    Review::factory()->create(['order_id' => $order->id]);
    $otherLot = Lot::factory()->live()->create();

    $this->artisan('aucvy:simulate', ['--purge' => true])
        ->expectsOutputToContain('2 demokavels weggehaald')
        ->assertSuccessful();

    expect(Lot::query()->whereKey([$botLot->id, $soldLot->id])->exists())->toBeFalse()
        ->and(Order::query()->whereKey($order->id)->exists())->toBeFalse()
        ->and($otherLot->fresh())->not->toBeNull()
        // Geen open veilingen zonder kavel: het vangnet hoeft er niets meer mee.
        ->and($botAuction->fresh()->closed_at)->not->toBeNull()
        ->and($earlierAuction->fresh()->closed_at)->not->toBeNull()
        ->and(Auction::overdue()->count())->toBe(0);
});

it('plaatst met --kitchens keukens om op te bieden en af te mijnen, met foto en lopend tot na de eindtijd', function () {
    $this->seed(CategorySeeder::class);
    $this->travelTo(CarbonImmutable::parse('2026-12-02 08:30', 'Europe/Amsterdam'));

    $this->artisan('aucvy:simulate', ['--kitchens' => true, '--until' => '12:00'])
        ->expectsOutputToContain('7 keukens geplaatst')
        ->assertSuccessful();

    $kitchens = Lot::query()->with(['auction', 'media', 'category'])->get();
    $until = CarbonImmutable::parse('2026-12-02 12:00', 'Europe/Amsterdam');
    $calculator = app(DutchPriceCalculator::class);

    expect($kitchens)->toHaveCount(7)
        ->and($kitchens->pluck('category.slug')->unique()->all())->toBe(['horeca-keuken-complete-keukens'])
        ->and($kitchens->every(fn (Lot $lot): bool => $lot->media->count() === 2 && $lot->auction->ends_at->gte($until)))->toBeTrue()
        ->and($kitchens->where('sale_type', SaleType::Auction)->count())->toBe(4)
        // Om twaalf uur Nederlandse tijd, niet om twaalf uur UTC.
        ->and($kitchens->map(fn (Lot $lot): string => $lot->auction->fresh()->ends_at->timezone('Europe/Amsterdam')->format('H:i'))->sort()->first())->toBe('12:00');

    // Een afslag zakt de hele ochtend door en raakt de bodem pas vlak voor de eindtijd.
    $dutch = $kitchens->where('sale_type', SaleType::Dutch);
    expect($dutch)->toHaveCount(3);

    foreach ($dutch as $lot) {
        expect($calculator->hasReachedFloor($lot->auction, $until->subMinutes(30)))->toBeFalse()
            ->and($calculator->hasReachedFloor($lot->auction, $until->addMinutes($lot->auction->ends_at->diffInMinutes($until, true))))->toBeTrue()
            ->and($calculator->priceAt($lot->auction, CarbonImmutable::parse('2026-12-02 09:00', 'Europe/Amsterdam')))->toBeLessThan($lot->auction->dutch_start_cents);
    }

    // Eén afslag blijft onder de borggrens: afmijnen kan dan zonder borg.
    expect($dutch->contains(fn (Lot $lot): bool => $lot->auction->dutch_start_cents < (int) config('aucvy.deposit.threshold_cents')))->toBeTrue();
});
