<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Auctions\Actions\PlaceAutoBid;
use App\Auctions\Actions\PlaceBid;
use App\Auctions\Exceptions\BidRejected;
use App\Auctions\Support\BidGuards;
use App\Auctions\Support\IncrementTable;
use App\Auctions\Support\ViewerPresence;
use App\Enums\DepositStatus;
use App\Enums\KycStatus;
use App\Enums\LotCondition;
use App\Enums\LotStatus;
use App\Enums\SaleType;
use App\Enums\ValueConfidence;
use App\Enums\VatRegime;
use App\Models\Auction;
use App\Models\Category;
use App\Models\Deposit;
use App\Models\LedgerEntry;
use App\Models\Lot;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use App\Support\DemoPhotos;
use App\Support\Money\Money;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Laat het platform leven: een groepje gesimuleerde bieders biedt via de
 * échte biedmotor (borg, staffel, anti-snipe, events - alles geldt), en de
 * kijkersteller ademt organisch mee. Voor demo's op lokaal en staging.
 *
 *     php artisan aucvy:simulate            # blijft draaien, Ctrl+C stopt
 *     php artisan aucvy:simulate --once     # één beurt (voor tests)
 *
 * Draait de queue-worker mee, dan zie je alles realtime in de browser;
 * zonder worker haalt de pollingfallback de stand elke paar seconden op.
 */
final class SimulateActivity extends Command
{
    protected $signature = 'aucvy:simulate {--once : Eén beurt en stoppen} {--min=6 : Minimale pauze in seconden} {--max=18 : Maximale pauze in seconden} {--publish : Plaats in deze beurt gegarandeerd een nieuwe kavel} {--spread : Verdeel dubbele demokavels over de catalogus en stop} {--purge : Haal alle kavels van de simulatiebieders weg en stop} {--kitchens : Plaats de demokeukens (veilingen en afslagen) en stop} {--fill=0 : Plaats dit aantal willekeurige kavels en stop} {--until=12:00 : Tot wanneer de demokeukens lopen}';

    protected $description = 'Simuleert bieders en kijkers op de lopende veilingen (niet voor productie)';

    /**
     * Kijkerstokens per veiling, zodat de teller stabiel ademt in plaats
     * van elke beurt te verspringen.
     *
     * @var array<int, array<int, string>>
     */
    private array $viewers = [];

    public function handle(PlaceBid $placeBid, PlaceAutoBid $placeAutoBid, BidGuards $guards, ViewerPresence $presence): int
    {
        if (app()->isProduction()) {
            $this->error('De simulator draait niet op productie.');

            return self::FAILURE;
        }

        if ($this->option('spread')) {
            $this->info($this->spread().' demokavels verdeeld over de catalogus.');

            return self::SUCCESS;
        }

        $bots = $this->bots();

        // De voorbereiding van een demo: leeghalen, keukens en een gevulde lijst. Daarna stopt het command.
        if ($this->option('purge') || $this->option('kitchens') || (int) $this->option('fill') > 0) {
            if ($this->option('purge')) {
                $this->info($this->purge().' demokavels weggehaald.');
            }

            if ($this->option('kitchens')) {
                $until = $this->demoUntil();
                $this->info($this->publishKitchens($bots, $until).' keukens geplaatst, lopend tot na '.$until->format('H:i').'.');
            }

            for ($i = 0; $i < (int) $this->option('fill'); $i++) {
                $this->publishLot($bots);
            }

            return self::SUCCESS;
        }
        $this->info('Simulator gestart met '.count($bots).' bieders. Ctrl+C stopt.');

        do {
            $this->tick($bots, $placeBid, $placeAutoBid, $guards, $presence);

            if ($this->option('once')) {
                break;
            }

            sleep(random_int((int) $this->option('min'), (int) $this->option('max')));
        } while (true);

        return self::SUCCESS;
    }

    /**
     * @param  array<int, User>  $bots
     */
    private function tick(array $bots, PlaceBid $placeBid, PlaceAutoBid $placeAutoBid, BidGuards $guards, ViewerPresence $presence): void
    {
        // Zo nu en dan verschijnt er een verse kavel - veiling, afslag of
        // koop direct, verspreid over de categorieën.
        if ($this->option('publish') || random_int(1, 100) <= 10) {
            $this->publishLot($bots);
        }

        $auctions = Auction::query()
            ->whereHas('lot', fn ($query) => $query->whereIn('status', [LotStatus::Live, LotStatus::Closing]))
            ->with('lot')
            ->get()
            ->filter(fn (Auction $auction): bool => ! $auction->isClosed());

        foreach ($auctions as $auction) {
            $this->breatheViewers($auction, $presence);
        }

        $candidates = $auctions
            ->filter(fn (Auction $auction): bool => $auction->lot->sale_type === SaleType::Auction)
            ->filter(fn (Auction $auction): bool => $auction->extension_count <= 5)
            ->filter(fn (Auction $auction): bool => $auction->current_price_cents < $this->priceCeiling($auction));

        if ($candidates->isEmpty()) {
            $this->line('Geen veiling waar nog gezond op te bieden valt.');

            return;
        }

        /** @var Auction $auction */
        $auction = $candidates->random();

        $bot = collect($bots)
            ->reject(fn (User $candidate): bool => $guards->isLeading($auction, $candidate))
            ->random();

        $this->ensureDeposit($auction, $bot);

        $table = IncrementTable::forAuction($auction);
        $minimum = $guards->minimumBid($auction);
        // Meestal het minimum, soms een stap of twee erboven - zoals mensen.
        $amount = $minimum + random_int(0, 2) * (random_int(1, 100) <= 30 ? $table->stepFor($minimum) : 0);

        try {
            $placeBid->handle(
                auction: $auction,
                user: $bot,
                amountCents: $amount,
                idempotencyKey: 'sim:'.Str::uuid()->toString(),
            );
        } catch (BidRejected $rejection) {
            $this->line("Bod geweigerd ({$rejection->reason->value}) - volgende beurt.");

            return;
        }

        $this->line(sprintf(
            '%s  %s bood %s op "%s"',
            now()->timezone(config('aucvy.display_timezone'))->format('H:i:s'),
            $bot->publicName(),
            Money::format($amount),
            Str::limit($auction->lot->title, 40),
        ));

        // Af en toe zet iemand een maximum: dan zie je proxygevechten ontstaan.
        if (random_int(1, 100) <= 15) {
            $maximum = $amount + random_int(3, 8) * $table->stepFor($amount);

            try {
                $placeAutoBid->handle($auction->fresh(), $bot, $maximum);
                $this->line("        {$bot->publicName()} stapt automatisch mee tot ".Money::format($maximum));
            } catch (BidRejected) {
                // Prima - een maximum is een extraatje, geen doel.
            }
        }
    }

    /**
     * Plaatst een nieuwe kavel uit de catalogus: realistische titel, waarde-
     * indicatie met jitter, en een willekeurige verkoopvorm met passende
     * instellingen, en twee demofoto's die bij de titel passen.
     *
     * @param  array<int, User>  $bots
     */
    private function publishLot(array $bots): void
    {
        $item = $this->catalogue()[array_rand($this->catalogue())];
        $saleType = [SaleType::Auction, SaleType::Auction, SaleType::Dutch, SaleType::BuyNow][random_int(0, 3)];

        $this->createLot($item, $bots[array_rand($bots)], $saleType);
    }

    /**
     * Zet één kavel live via dezelfde velden als een echte verkoper. Zonder
     * sluittijd sluit hij over één tot zes dagen; een afslag met een
     * sluittijd zakt zo dat hij pas rond die tijd de bodem raakt.
     *
     * @param  array{title: string, description: string, category: string, value_min_cents: int, value_max_cents: int}  $item
     */
    private function createLot(array $item, User $seller, SaleType $saleType, ?CarbonImmutable $endsAt = null, bool $exactValue = false): ?Lot
    {
        $category = Category::query()->where('slug', $item['category'])->first();

        if ($category === null) {
            return null;
        }

        // Jitter van -15% tot +15% zodat dezelfde titel nooit dezelfde
        // cijfers heeft.
        $jitter = fn (int $cents): int => $exactValue ? $cents : (int) round($cents * random_int(85, 115) / 100 / 500) * 500;
        $valueMin = $jitter($item['value_min_cents']);
        $valueMax = max($valueMin + 50_00, $jitter($item['value_max_cents']));

        [$lot, $label] = Model::unguarded(function () use ($item, $category, $seller, $saleType, $valueMin, $valueMax, $endsAt): array {
            $suffix = random_int(1000, 9999);

            do {
                $publicId = (string) random_int(20_000, 89_999);
            } while (Lot::query()->where('public_id', $publicId)->exists());

            $lot = Lot::create([
                'public_id' => $publicId,
                'seller_id' => $seller->id,
                'category_id' => $category->id,
                'title' => $item['title'],
                'slug' => Str::slug($item['title']).'-'.$suffix,
                'description' => $item['description'],
                'condition' => [LotCondition::New, LotCondition::LikeNew, LotCondition::Good, LotCondition::Used][random_int(0, 3)],
                'status' => LotStatus::Live,
                'sale_type' => $saleType,
                'vat_regime' => random_int(0, 1) === 1 ? VatRegime::Vat21 : VatRegime::Margin,
                'value_min_cents' => $valueMin,
                'value_max_cents' => $valueMax,
                'value_confidence' => [ValueConfidence::Medium, ValueConfidence::High, ValueConfidence::Medium][random_int(0, 2)],
                'transport_from_cents' => random_int(0, 1) === 1 ? random_int(6, 40) * 1_000 : null,
                'pickup_only' => false,
                'viewing_available' => random_int(0, 1) === 1,
                'quantity' => 1,
                'completeness_score' => random_int(55, 92),
                'published_at' => now(),
            ]);

            $fixedEnd = $endsAt !== null;
            $endsAt ??= CarbonImmutable::now()->addHours(random_int(20, 140));

            // Een afslag met een vaste sluittijd zakt elke twintig seconden en raakt de bodem pas een kwartier daarvoor.
            $dutchStart = (int) round($valueMax * 1.25 / 500) * 500;
            $dutchFloor = (int) round($valueMin * 0.5 / 500) * 500;
            $dutchInterval = $fixedEnd ? 20 : [20, 25, 30][random_int(0, 2)];
            $dutchSteps = max(1, intdiv(max(60, $endsAt->getTimestamp() - now()->getTimestamp() - 900), $dutchInterval));
            $dutchStep = $fixedEnd
                ? max(100, (int) ceil(($dutchStart - $dutchFloor) / $dutchSteps / 100) * 100)
                : max(2_500, (int) round($valueMax / 80 / 500) * 500);

            $auction = [
                'lot_id' => $lot->id,
                'starts_at' => now(),
                'ends_at' => $endsAt,
                'original_ends_at' => $endsAt,
                'increment_table' => config('aucvy.auction.increment_table'),
                'anti_snipe_window_s' => config('aucvy.auction.anti_snipe_window_seconds'),
                'anti_snipe_extend_s' => config('aucvy.auction.anti_snipe_extend_seconds'),
            ];

            $label = match ($saleType) {
                SaleType::Auction => 'veiling',
                SaleType::Dutch => 'afslag',
                SaleType::BuyNow => 'koop direct',
            };

            match ($saleType) {
                // Start onder de indicatie: dan valt er wat te winnen.
                SaleType::Auction => Auction::create([
                    ...$auction,
                    'start_price_cents' => (int) round($valueMin * 0.45 / 500) * 500,
                    'current_price_cents' => (int) round($valueMin * 0.45 / 500) * 500,
                ]),
                // Start boven de indicatie en zakt erdoorheen.
                SaleType::Dutch => Auction::create([
                    ...$auction,
                    'start_price_cents' => $dutchStart,
                    'current_price_cents' => $dutchStart,
                    'dutch_start_cents' => $dutchStart,
                    'dutch_floor_cents' => $dutchFloor,
                    'dutch_step_cents' => $dutchStep,
                    'dutch_interval_s' => $dutchInterval,
                ]),
                SaleType::BuyNow => Auction::create([
                    ...$auction,
                    'start_price_cents' => (int) round($valueMin * 0.6 / 500) * 500,
                    'current_price_cents' => (int) round($valueMin * 0.6 / 500) * 500,
                    'buy_now_price_cents' => (int) round(($valueMin + $valueMax) / 2 / 500) * 500,
                    'buy_now_active' => true,
                ]),
            };

            return [$lot, $label];
        });

        // Een kavel zonder foto oogt in een demo kaal: twee passende demofoto's van wat er in de titel staat.
        DemoPhotos::attach($lot);

        $this->line(sprintf(
            '%s  Nieuw geplaatst (%s): "%s" door %s',
            now()->timezone(config('aucvy.display_timezone'))->format('H:i:s'),
            $label,
            Str::limit($lot->title, 45),
            $seller->publicName(),
        ));

        return $lot;
    }

    /**
     * Haalt alle kavels van de simulatiebieders weg, met hun veilingen,
     * biedingen, foto's en bestellingen. Kavels van andere accounts blijven
     * staan. Een bestelling houdt een kavel vast (restrict), dus eerst de
     * beoordelingen en de boekingen, dan de bestellingen, dan de kavels.
     *
     * Een kavel gaat zacht weg, zijn veiling blijft dus bestaan. Die wordt
     * hier gesloten, ook bij eerder weggehaalde demokavels; anders probeert
     * het vangnet (auctions:close-overdue) hem elke minuut te sluiten en
     * faalt het op de kavel die er niet meer is.
     */
    private function purge(): int
    {
        $botIds = collect($this->bots())->pluck('id');
        $lotIds = Lot::query()->whereIn('seller_id', $botIds)->pluck('id');
        $everyLotId = Lot::withTrashed()->whereIn('seller_id', $botIds)->pluck('id');

        DB::transaction(function () use ($lotIds, $everyLotId): void {
            foreach ($lotIds->chunk(200) as $chunk) {
                $orderIds = Order::query()->whereIn('lot_id', $chunk)->pluck('id');

                Review::query()->whereIn('order_id', $orderIds)->delete();
                LedgerEntry::query()->whereIn('order_id', $orderIds)->delete();
                Order::query()->whereIn('id', $orderIds)->delete();
                Lot::query()->whereIn('id', $chunk)->delete();
            }

            foreach ($everyLotId->chunk(200) as $chunk) {
                Auction::query()->whereIn('lot_id', $chunk)->whereNull('closed_at')->update(['closed_at' => now()]);
            }
        });

        return $lotIds->count();
    }

    /**
     * De keukens voor de demo van Raphael: veilingen om op te bieden en
     * afslagen om af te mijnen, die allemaal tot na de eindtijd lopen. De
     * afslagen raken pas een kwartier voor de eindtijd hun bodem; twee
     * blijven onder de borggrens, zodat bieden en afmijnen zonder borg kan.
     *
     * @param  array<int, User>  $bots
     */
    private function publishKitchens(array $bots, CarbonImmutable $until): int
    {
        $category = 'horeca-keuken-complete-keukens';
        $kitchens = [
            [SaleType::Auction, 0, ['title' => 'Witte keuken met kookeiland en Quooker', 'description' => 'Showroomkeuken van 3,8 meter met kookeiland, inductiekookplaat, Quooker, combi-oven en vaatwasser. Gedemonteerd en genummerd, klaar voor transport.', 'value_min_cents' => 650_000, 'value_max_cents' => 950_000]],
            [SaleType::Dutch, 15, ['title' => 'Grijze greeploze keuken met Bora-kookplaat', 'description' => 'Matgrijze greeploze keuken van 4,2 meter met Bora-kookplaat met afzuiging, twee Siemens-ovens en een koel-vriescombinatie. Uit een showroom die verbouwt.', 'value_min_cents' => 800_000, 'value_max_cents' => 1_150_000]],
            [SaleType::Auction, 10, ['title' => 'Landelijke keuken met gasfornuis, 3,6 meter', 'description' => 'Witte landelijke keuken met eiken werkblad, vijfpits gasfornuis met oven en een spoelbak van keramiek. Lichte gebruikssporen op het werkblad.', 'value_min_cents' => 120_000, 'value_max_cents' => 200_000]],
            [SaleType::Dutch, 20, ['title' => 'Blauwe hoekkeuken met Smeg-fornuis', 'description' => 'Hoekkeuken in staalblauw met Smeg-fornuis, afzuigkap, inbouwkoelkast en vaatwasser. Uit een modelwoning, nauwelijks gebruikt.', 'value_min_cents' => 150_000, 'value_max_cents' => 190_000]],
            [SaleType::Auction, 20, ['title' => 'Complete designkeuken met Siemens-apparatuur', 'description' => 'Showroomkeuken van 4,2 meter met kookeiland, inductie, twee ovens en een vaatwasser.', 'value_min_cents' => 600_000, 'value_max_cents' => 900_000]],
            [SaleType::Auction, 30, ['title' => 'Kantinekeuken met koelkast en vaatwasser', 'description' => 'Compacte kantinekeuken van 2,4 meter uit een kantoorpand, met koelkast, vaatwasser, kookplaat en close-upper. Direct mee te nemen.', 'value_min_cents' => 60_000, 'value_max_cents' => 95_000]],
            [SaleType::Dutch, 30, ['title' => 'Complete horecakeuken RVS met afzuigkap', 'description' => 'RVS-werkbanken, een zesspits fornuis, een frituur en een afzuigkap van drie meter uit een restaurant dat sluit. Alles werkend uit bedrijf genomen.', 'value_min_cents' => 450_000, 'value_max_cents' => 700_000]],
        ];

        $placed = 0;

        foreach ($kitchens as $index => [$saleType, $minutesAfter, $item]) {
            $lot = $this->createLot(
                [...$item, 'category' => $category],
                $bots[$index % count($bots)],
                $saleType,
                $until->addMinutes($minutesAfter),
                exactValue: true,
            );

            $placed += $lot !== null ? 1 : 0;
        }

        return $placed;
    }

    /**
     * De eindtijd van de demo in de weergavetijdzone, bijvoorbeeld "12:00";
     * ligt die tijd vandaag al achter ons, dan morgen.
     */
    private function demoUntil(): CarbonImmutable
    {
        $until = CarbonImmutable::parse((string) ($this->option('until') ?: '12:00'), (string) config('aucvy.display_timezone'));

        // Eloquent rekent bij het opslaan niet om: in de tijdzone van de app, anders sluit alles een uur later.
        return ($until->isPast() ? $until->addDay() : $until)->setTimezone((string) config('app.timezone'));
    }

    /**
     * Een demo met twaalf keer dezelfde trilplaat oogt niet vol maar herhaald.
     * Lopende kavels van de simulatiebieders waarvan de titel al twee keer
     * voorkomt, krijgen een ander product uit de catalogus met een
     * vergelijkbare waarde (zodat de stand en de biedingen blijven kloppen),
     * met de bijpassende tekst, categorie en foto's.
     */
    private function spread(): int
    {
        $catalogue = collect($this->catalogue());
        $categories = Category::query()->whereIn('slug', $catalogue->pluck('category'))->pluck('id', 'slug');

        $lots = Lot::query()
            ->whereIn('seller_id', collect($this->bots())->pluck('id'))
            ->whereIn('status', [LotStatus::Live, LotStatus::Closing])
            ->whereNotNull('value_min_cents')
            ->orderBy('id')
            ->get();

        $usage = $lots->countBy('title')->all();
        $seen = [];
        $moved = 0;

        foreach ($lots as $lot) {
            $seen[$lot->title] = ($seen[$lot->title] ?? 0) + 1;

            if ($seen[$lot->title] <= 2) {
                continue;
            }

            $valueMin = (int) $lot->value_min_cents;
            $choice = $catalogue
                ->filter(fn (array $item): bool => isset($categories[$item['category']])
                    && abs($item['value_min_cents'] - $valueMin) <= $valueMin * 0.4)
                ->sortBy(fn (array $item): string => sprintf('%05d-%012d', $usage[$item['title']] ?? 0, abs($item['value_min_cents'] - $valueMin)))
                ->first();

            if ($choice === null || ($usage[$choice['title']] ?? 0) >= $usage[$lot->title] - 1) {
                continue;
            }

            $usage[$lot->title]--;
            $usage[$choice['title']] = ($usage[$choice['title']] ?? 0) + 1;

            $lot->forceFill([
                'title' => $choice['title'],
                'slug' => Str::slug($choice['title']).'-'.random_int(1000, 9999),
                'description' => $choice['description'],
                'category_id' => $categories[$choice['category']],
            ])->save();

            DemoPhotos::attach($lot);
            $moved++;
        }

        return $moved;
    }

    /**
     * Realistische kavels om te plaatsen, verspreid over de categorieën.
     *
     * @return array<int, array{title: string, description: string, category: string, value_min_cents: int, value_max_cents: int}>
     */
    private function catalogue(): array
    {
        return [
            ['title' => 'Elektrische heftruck Jungheinrich EFG 216', 'description' => 'Hefvermogen 1.600 kg, triplex mast, accu vervangen in 2024. Direct inzetbaar uit een draaiend magazijn.', 'category' => 'machines-techniek-heftrucks', 'value_min_cents' => 850_000, 'value_max_cents' => 1_150_000],
            ['title' => 'Afkortzaag met toevoerbaan, Metabo KGS 315', 'description' => 'Uit een timmerwerkplaats. Zaagblad recent vervangen, toevoerbaan van drie meter inbegrepen.', 'category' => 'machines-techniek-houtbewerking', 'value_min_cents' => 45_000, 'value_max_cents' => 85_000],
            ['title' => 'Schroefcompressor Atlas Copco GA11', 'description' => '11 kW, 8 bar, 21.000 draaiuren. Onderhoudshistorie aanwezig, laatste beurt februari.', 'category' => 'machines-techniek-compressoren-pompen', 'value_min_cents' => 320_000, 'value_max_cents' => 480_000],
            ['title' => 'Horeca-koelwerkbank RVS, drie deuren', 'description' => 'Gastro-norm, werkt op 230V. Lichte gebruikssporen op het werkblad, koeltechniek in orde.', 'category' => 'horeca-keuken-koeling-vriescellen', 'value_min_cents' => 65_000, 'value_max_cents' => 110_000],
            ['title' => 'Professioneel zesspits gasfornuis met oven', 'description' => 'Uit een restaurantkeuken, inclusief afdekplaten. Aansluitklaar voor aardgas.', 'category' => 'horeca-keuken-kookapparatuur', 'value_min_cents' => 90_000, 'value_max_cents' => 160_000],
            ['title' => 'Partij van 24 horecastoelen, eiken met leer', 'description' => 'Uniforme set uit een brasserie. Twee stoelen met lichte beschadiging aan de poot, eerlijk vermeld.', 'category' => 'horeca-keuken-horecameubilair', 'value_min_cents' => 55_000, 'value_max_cents' => 95_000],
            ['title' => 'Partij van 16 Herman Miller Aeron bureaustoelen', 'description' => 'Maat B, volledig verstelbaar. Uit een kantoorontruiming, allemaal gecontroleerd op de mechanieken.', 'category' => 'kantoor-inventaris-bureaustoelen', 'value_min_cents' => 380_000, 'value_max_cents' => 560_000],
            ['title' => 'Complete vergaderinventaris: tafel plus 12 stoelen', 'description' => 'Massief eiken vergadertafel van vier meter met bijpassende stoelen en een dressoir.', 'category' => 'kantoor-inventaris-complete-inventaris', 'value_min_cents' => 120_000, 'value_max_cents' => 210_000],
            ['title' => 'Partij zit-sta bureaus, elektrisch verstelbaar (8 stuks)', 'description' => 'Merk Linak-onderstel, blad 160x80. Alle motoren getest.', 'category' => 'kantoor-inventaris-bureaus-kasten', 'value_min_cents' => 140_000, 'value_max_cents' => 240_000],
            ['title' => 'Gesloten aanhanger, dubbelasser 2.600 kg', 'description' => 'Afmeting 300x150x180. Nieuwe banden, kentekenbewijs aanwezig, disselslot inbegrepen.', 'category' => 'voertuigen-transport-aanhangers-opleggers', 'value_min_cents' => 210_000, 'value_max_cents' => 320_000],
            ['title' => 'Rolsteiger 8 meter werkhoogte, compleet', 'description' => 'Inclusief stabilisatoren, kantplanken en twee platforms. Keuringssticker tot volgend jaar.', 'category' => 'bouw-materieel-steigers', 'value_min_cents' => 85_000, 'value_max_cents' => 140_000],
            ['title' => 'Trilplaat Wacker Neuson DPU 4545', 'description' => 'Diesel, 45 kN. Vers onderhoud, start direct. Uit een beëindigd grondverzetbedrijf.', 'category' => 'bouw-materieel-grondverzet', 'value_min_cents' => 180_000, 'value_max_cents' => 290_000],
            ['title' => 'Restpartij werkkleding, 240 stuks, nieuw in verpakking', 'description' => 'Mix van maten M t/m XXL, bekende merken. Doorverkoop toegestaan.', 'category' => 'winkel-voorraad-restpartijen', 'value_min_cents' => 95_000, 'value_max_cents' => 170_000],
            ['title' => 'Winkelinrichting: toonbank plus 12 meter wandstelling', 'description' => 'Licht eiken met stalen frames. Demontage door koper, alles gelabeld.', 'category' => 'winkel-voorraad-displays-inrichting', 'value_min_cents' => 75_000, 'value_max_cents' => 130_000],
            ['title' => 'Consoleboot 4,7 meter met 50pk viertakt', 'description' => 'Inclusief trailer. Motor uit 2021, 90 draaiuren, antifouling vorig seizoen.', 'category' => 'boten-recreatie-sloepen', 'value_min_cents' => 950_000, 'value_max_cents' => 1_400_000],
            ['title' => 'Sony FX3 cinema-camera met twee lenzen', 'description' => 'Inclusief 24-70 f/2.8 en 85 f/1.8, drie accu\'s en koffer. Sluiterteller laag.', 'category' => 'elektronica-cameras-optiek', 'value_min_cents' => 380_000, 'value_max_cents' => 520_000],
            ['title' => 'Partij van 10 Dell Latitude laptops, 14 inch', 'description' => 'i7, 16GB, 512GB, allemaal gewist en voorzien van verse installatie. Lichte gebruikssporen.', 'category' => 'elektronica-computers', 'value_min_cents' => 240_000, 'value_max_cents' => 380_000],
            // Elke titel hieronder heeft een eigen, gecontroleerde foto in App\Support\DemoPhotos::BY_TITLE.
            ['title' => 'Vorkheftruck Linde H25 diesel, 2,5 ton', 'description' => 'Bouwjaar 2017, 6.900 draaiuren, sideshift en nieuwe banden. Rijdt en heft zonder lekkage.', 'category' => 'machines-techniek-heftrucks', 'value_min_cents' => 1_150_000, 'value_max_cents' => 1_600_000],
            ['title' => 'Palletstelling 40 strekkende meter, 3 niveaus', 'description' => 'Staanders van 4 meter, liggers en aanrijbeveiliging. Gedemonteerd en gebundeld, klaar voor transport.', 'category' => 'machines-techniek-heftrucks', 'value_min_cents' => 180_000, 'value_max_cents' => 290_000],
            ['title' => 'Formaatzaag Altendorf F45 met schuiftafel', 'description' => 'Schuiftafel van 3,2 meter, digitale aanslag en voorritser. Uit een meubelmakerij die stopt.', 'category' => 'machines-techniek-houtbewerking', 'value_min_cents' => 650_000, 'value_max_cents' => 950_000],
            ['title' => 'Minigraafmachine Kubota KX019-4', 'description' => '1,9 ton, 2.300 draaiuren, drie bakken en een snelwissel. Rubberrupsen in goede staat.', 'category' => 'machines-techniek-graafmachines', 'value_min_cents' => 1_400_000, 'value_max_cents' => 1_900_000],
            ['title' => 'Bouwcontainer met schaftruimte, 6 meter', 'description' => 'Geïsoleerd, met verwarming, verlichting en twee ramen. Op te halen met een kraanwagen.', 'category' => 'bouw-materieel-gereedschap', 'value_min_cents' => 280_000, 'value_max_cents' => 420_000],
            ['title' => 'Steigermateriaal, partij voor 200 m² gevel', 'description' => 'Staanders, liggers, vloeren en koppelingen. Alles geteld en per soort gebundeld.', 'category' => 'bouw-materieel-steigers', 'value_min_cents' => 420_000, 'value_max_cents' => 650_000],
            ['title' => 'Espressomachine La Marzocco Linea PB, 2-groeps', 'description' => 'Uit een koffiebar die verbouwt. Jaarlijks onderhouden, ontkalkt en getest, met twee portafilters.', 'category' => 'horeca-keuken-kookapparatuur', 'value_min_cents' => 250_000, 'value_max_cents' => 340_000],
            ['title' => 'Koffiemolen Mazzer Kony, on demand', 'description' => 'Conische maalschijven, recent vervangen. Uit dezelfde koffiebar als de espressomachine.', 'category' => 'horeca-keuken-kookapparatuur', 'value_min_cents' => 60_000, 'value_max_cents' => 95_000],
            ['title' => 'Combisteamer Rational iCombi Pro 6-1/1', 'description' => 'Bouwjaar 2020, met onderstel en reinigingstabletten. Service in het voorjaar.', 'category' => 'horeca-keuken-kookapparatuur', 'value_min_cents' => 420_000, 'value_max_cents' => 560_000],
            ['title' => 'Bakoven Unox 4 niveaus, heteluchtoven', 'description' => 'Uit een lunchroom. Werkt op krachtstroom, inclusief vier bakplaten.', 'category' => 'horeca-keuken-kookapparatuur', 'value_min_cents' => 120_000, 'value_max_cents' => 190_000],
            ['title' => 'Planetaire mixer 10 liter met drie hulpstukken', 'description' => 'Garde, haak en menger. Gebruikt in een banketbakkerij, motor loopt stil.', 'category' => 'horeca-keuken-kookapparatuur', 'value_min_cents' => 45_000, 'value_max_cents' => 75_000],
            ['title' => 'Doorschuifvaatwasser Hobart met voorspoeltafel', 'description' => 'RVS, inclusief korven en de voorspoeldouche. Ontkalkt bij de laatste servicebeurt.', 'category' => 'horeca-keuken-kookapparatuur', 'value_min_cents' => 160_000, 'value_max_cents' => 260_000],
            ['title' => 'IJsblokjesmachine Hoshizaki, 50 kg per dag', 'description' => 'Luchtgekoeld, met voorraadbak. Recent gereinigd en gedesinfecteerd.', 'category' => 'horeca-keuken-koeling-vriescellen', 'value_min_cents' => 80_000, 'value_max_cents' => 130_000],
            ['title' => 'Koelvitrine met twee glazen deuren', 'description' => 'Uit een delicatessenzaak. Led-verlichting, koelt stabiel op 3 graden.', 'category' => 'horeca-keuken-koeling-vriescellen', 'value_min_cents' => 70_000, 'value_max_cents' => 115_000],
            ['title' => 'Complete designkeuken met Siemens-apparatuur', 'description' => 'Showroomkeuken van 4,2 meter met kookeiland, inductie, twee ovens en een vaatwasser.', 'category' => 'horeca-keuken-complete-keukens', 'value_min_cents' => 600_000, 'value_max_cents' => 900_000],
            ['title' => 'Statafels en barkrukken, 14-delig', 'description' => 'Vier statafels met tien barkrukken uit een grand café. Stoffering in goede staat.', 'category' => 'horeca-keuken-horecameubilair', 'value_min_cents' => 70_000, 'value_max_cents' => 120_000],
            ['title' => 'Loungebank velours, 4 meter', 'description' => 'Modulair, in donkergroen velours. Uit een hotellobby, stoffering professioneel gereinigd.', 'category' => 'horeca-keuken-horecameubilair', 'value_min_cents' => 90_000, 'value_max_cents' => 150_000],
            ['title' => 'Tuinset teak voor dakterras, 8 personen', 'description' => 'Tafel van 2,4 meter met acht stoelen. Vorig seizoen geolied.', 'category' => 'horeca-keuken-horecameubilair', 'value_min_cents' => 140_000, 'value_max_cents' => 220_000],
            ['title' => 'Partij van 40 vergaderstoelen, stapelbaar', 'description' => 'Zwart netweave met armleuningen. Uit een congrescentrum, allemaal gecontroleerd.', 'category' => 'kantoor-inventaris-bureaustoelen', 'value_min_cents' => 120_000, 'value_max_cents' => 200_000],
            ['title' => 'Flexplekken met scheidingswand, 10 stuks', 'description' => 'Bureaus van 160x80 met akoestische tussenwanden en kabelgoten.', 'category' => 'kantoor-inventaris-bureaus-kasten', 'value_min_cents' => 180_000, 'value_max_cents' => 280_000],
            ['title' => 'Archiefkasten staal, 9 stuks', 'description' => 'Roldeurkasten van 198 cm hoog, met sleutels. Lichte gebruikssporen.', 'category' => 'kantoor-inventaris-bureaus-kasten', 'value_min_cents' => 90_000, 'value_max_cents' => 140_000],
            ['title' => 'Lockerkast met 24 vakken', 'description' => 'Metalen personeelslockers met cijfersloten. Uit een distributiecentrum.', 'category' => 'kantoor-inventaris-bureaus-kasten', 'value_min_cents' => 40_000, 'value_max_cents' => 70_000],
            ['title' => 'Receptiebalie wit hoogglans, 3 meter', 'description' => 'Met verlichte front en afsluitbare lades. Demontage door de koper.', 'category' => 'kantoor-inventaris-complete-inventaris', 'value_min_cents' => 60_000, 'value_max_cents' => 110_000],
            ['title' => 'Akoestische wandpanelen, 40 stuks', 'description' => 'Vilt in antraciet en blauw, 120x60 cm. Met montageclips.', 'category' => 'kantoor-inventaris-complete-inventaris', 'value_min_cents' => 50_000, 'value_max_cents' => 85_000],
            ['title' => 'Hanglampen design, partij van 12', 'description' => 'Messing met opaalglas, inclusief plafondkappen. Uit een restaurant dat verbouwt.', 'category' => 'kantoor-inventaris-complete-inventaris', 'value_min_cents' => 70_000, 'value_max_cents' => 120_000],
            ['title' => 'Kantoorinventaris complete verdieping, 30 werkplekken', 'description' => 'Bureaus, stoelen, kasten en een pantry. Alles in één keer op te halen.', 'category' => 'kantoor-inventaris-complete-inventaris', 'value_min_cents' => 900_000, 'value_max_cents' => 1_400_000],
            ['title' => 'Presentatiescherm 86 inch met standaard', 'description' => 'Interactief touchscreen met verrijdbare standaard en afstandsbediening.', 'category' => 'kantoor-inventaris-it-elektronica', 'value_min_cents' => 140_000, 'value_max_cents' => 220_000],
            ['title' => 'Partij van 30 Dell monitoren, 27 inch', 'description' => 'QHD met in hoogte verstelbare voet. Allemaal getest, zonder pixelfouten.', 'category' => 'kantoor-inventaris-it-elektronica', 'value_min_cents' => 180_000, 'value_max_cents' => 300_000],
            ['title' => 'Partij van 20 HP EliteBook laptops', 'description' => 'i5, 16GB, 256GB SSD, gewist en opnieuw geïnstalleerd. Met laders.', 'category' => 'elektronica-computers', 'value_min_cents' => 300_000, 'value_max_cents' => 460_000],
            ['title' => 'Canon EOS R5 camera met RF 24-105 lens', 'description' => 'Uit een fotostudio, sluiterteller 28.000. Inclusief twee accu\'s en tas.', 'category' => 'elektronica-cameras-optiek', 'value_min_cents' => 280_000, 'value_max_cents' => 380_000],
            ['title' => 'PlayStation 5, partij van 6 met controllers', 'description' => 'Uit een gameroom die sluit. Alle consoles getest, met twee controllers per stuk.', 'category' => 'elektronica-audio-video', 'value_min_cents' => 150_000, 'value_max_cents' => 230_000],
            ['title' => 'Sloep 6,5 meter met elektromotor', 'description' => 'Polyester romp, kussens en buiskap. Accu\'s twee jaar oud, inclusief trailer.', 'category' => 'boten-recreatie-sloepen', 'value_min_cents' => 1_200_000, 'value_max_cents' => 1_700_000],
            ['title' => 'Partij bedrijfskleding, 180 stuks nieuw', 'description' => 'Polo\'s, softshells en broeken in maten S t/m XXL, zonder logo.', 'category' => 'winkel-voorraad-kleding-mode', 'value_min_cents' => 70_000, 'value_max_cents' => 120_000],
            ['title' => 'Projectvloer eiken visgraat, 80 m²', 'description' => 'Nieuw in de verpakking, restpartij van een project. Geborsteld en geolied.', 'category' => 'winkel-voorraad-restpartijen', 'value_min_cents' => 320_000, 'value_max_cents' => 480_000],
        ];
    }

    /**
     * De kijkersteller ademt: elke beurt komt er soms iemand bij of gaat er
     * iemand weg, binnen een band van twee tot negen kijkers.
     */
    private function breatheViewers(Auction $auction, ViewerPresence $presence): void
    {
        $tokens = $this->viewers[$auction->id] ?? [];

        $delta = random_int(-1, 1);
        $target = max(2, min(9, count($tokens) + $delta));

        while (count($tokens) < $target) {
            $tokens[] = 'sim-'.Str::random(12);
        }
        while (count($tokens) > $target) {
            array_pop($tokens);
        }

        foreach ($tokens as $token) {
            $presence->beat($auction->id, $token);
        }

        $this->viewers[$auction->id] = $tokens;
    }

    /**
     * Waar de simulator stopt met bieden: anderhalf keer de bovenkant van de
     * waarde-indicatie, of vijf keer de startprijs als die er niet is. Een
     * demo die eindeloos doorbiedt is geen demo maar ruis.
     */
    private function priceCeiling(Auction $auction): int
    {
        $lot = $auction->lot;

        return $lot->value_max_cents !== null
            ? (int) round($lot->value_max_cents * 1.5)
            : $auction->start_price_cents * 5;
    }

    /**
     * @return array<int, User>
     */
    private function bots(): array
    {
        $names = [
            'Jeroen de Boer', 'Sanne Visser', 'Pieter Bakker', 'Lotte van Dijk',
            'Thomas Mulder', 'Emma Smit', 'Daan Meijer', 'Fleur de Groot',
        ];

        // Zelfde vrijstelling als een seeder: dit command ís demodata.
        return Model::unguarded(fn (): array => collect($names)
            ->map(fn (string $name, int $index): User => tap(User::firstOrCreate(
                ['email' => 'sim'.($index + 1).'@aucvy.test'],
                [
                    'name' => $name,
                    'display_name' => null,
                    'password' => Str::random(32),
                    'email_verified_at' => now(),
                    'kyc_status' => KycStatus::Verified,
                    'kyc_verified_at' => now(),
                    'can_bid' => true,
                ],
            ), function (User $bot): void {
                // Kleine biedingen vragen een geverifieerd telefoonnummer; ook bij bieders van vóór die regel.
                if ($bot->getAttributes()['phone_verified_at'] ?? null) {
                    return;
                }

                $bot->forceFill(['phone_verified_at' => now()])->save();
            }))->all());
    }

    /**
     * Zelfde route als de DemoSeeder: de borggate blijft gewoon werken, we
     * simuleren alleen de betaalprovider.
     */
    private function ensureDeposit(Auction $auction, User $bot): void
    {
        Deposit::updateOrCreate(
            ['user_id' => $bot->id, 'auction_id' => $auction->id],
            [
                'amount_cents' => 25_000,
                'provider' => 'demo',
                'provider_id' => 'sim_'.Str::random(10),
                'status' => DepositStatus::Authorised,
            ],
        );
    }
}
