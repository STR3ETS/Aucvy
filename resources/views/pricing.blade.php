@use('App\Enums\CompanyPlan')
@use('App\Support\Money\Money')
@use('App\Support\PlatformFacts')

@php
    $percent = fn (float|int $value): string => rtrim(rtrim(number_format((float) $value, 1, ',', '.'), '0'), ',').'%';
    $whole = fn (int $cents): string => '€ '.number_format($cents / 100, 0, ',', '.');
    $facts = PlatformFacts::all();
    $borg = $whole((int) config('aucvy.deposit.threshold_cents'));
    $houdtermijn = (int) config('aucvy.orders.payout_hold_hours');
    $adminFee = (int) $facts['admin_fee_cents'];

    // De succesfee: de staffel op omzet als die aan staat, anders het tarief per plan.
    $usesTiers = PlatformFacts::usesFeeTiers();
    $rates = $usesTiers
        ? collect(PlatformFacts::feeTiers())->map(fn (array $tier): array => [
            'label' => $tier['up_to_cents'] === null ? 'Daarboven' : 'Tot '.$whole((int) $tier['up_to_cents']),
            'percent' => (float) $tier['percent'],
        ])->values()->all()
        : collect(CompanyPlan::cases())->map(fn (CompanyPlan $plan): array => [
            'label' => ucfirst($plan->value),
            'percent' => (float) $plan->defaultFeePercentage(),
        ])->values()->all();
    $first = $rates[0];
    $last = $rates[count($rates) - 1];

    // Wat een koper betaalt, in de volgorde van de kostenopbouw bij de kavel. [pictogram, label, titel, tekst]
    $buyerCosts = array_values(array_filter([
        ['gavel', 'Je bod', 'Zonder opgeld', 'Er komt geen veilingtoeslag bovenop. Wat je biedt, is de prijs van de kavel.'],
        ['tag', 'De btw', 'Marge of 21%', 'De verkoper kiest per kavel. Je ziet het bij de kavel staan, voordat je biedt.'],
        $adminFee > 0 ? ['file-text', 'Per bestelling', Money::format($adminFee).' administratiekosten', 'Eén keer per bestelling, exclusief btw. Niet per kavel.'] : null,
        ['truck', 'Als je wilt', 'Transport apart', 'Ophalen is gratis. Kies je transport, dan zie je de indicatie vooraf en regel je het na de hamerslag.'],
    ]));
@endphp

{{--
    Prijzen (briefing sectie 1): alleen wat vaststaat. De succesfee komt uit
    dezelfde bron als de afrekening (de staffel van 2 november 2026), de
    borgdrempel, de administratiekosten en de houdtermijn uit de instellingen.
    Pakketten en Ivy Boost zijn een besluit van Raphael en staan hier als
    "volgt". In de stijl van de home: het witte vel over de kop met de fee en
    de rekenhulp, de kostenopbouw voor kopers als tijdlijn en wat inbegrepen
    is als tegels.
--}}
<x-layouts.public title="Prijzen" eyebrow="Tarieven"
    meta-title="Prijzen: gratis plaatsen, succesfee bij verkoop · Aucvy"
    description="Geen abonnement en geen plaatsingskosten. Kopers betalen geen opgeld; verkopende bedrijven betalen een succesfee over een geslaagde verkoop."
    intro="Geen abonnement en geen plaatsingskosten. Kopers betalen geen opgeld; verkopende bedrijven een succesfee over een geslaagde verkoop.">
    <x-slot:headline>Plaatsen is gratis. <span class="g">Je betaalt bij verkoop.</span></x-slot:headline>
    <x-slot:lead>
        <p style="margin:0">Geen abonnement en geen plaatsingskosten. Kopers betalen geen opgeld; verkopende bedrijven een succesfee over een geslaagde verkoop.</p>
        <div class="page-actions" style="margin-top:18px">
            <a class="btn btn-primary" href="{{ route('sell') }}">Kavel plaatsen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            <a class="btn btn-outline-white" href="#kopers">Ik wil kopen</a>
        </div>
        <div class="d-hero-trust">
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Geen</b>&nbsp;abonnement</span>
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Ivy</b>&nbsp;inbegrepen</span>
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Niet verkocht,</b>&nbsp;geen kosten</span>
        </div>
    </x-slot:lead>
    <x-slot:actions>
        {{-- Zwevende kaarten: een rekenvoorbeeld met het begintarief, opgeld nul en niet verkocht, geen kosten. --}}
        <div class="d-floats" aria-hidden="true">
            <div class="d-fc p1">
                <div class="d-fc-sb"><span class="d-fc-k">Rekenvoorbeeld</span><span class="d-fc-pill">Verkocht</span></div>
                <span class="d-fc-t" style="margin-top:6px">Verkoopprijs {{ $whole(500000) }}</span>
                <ul class="d-fc-list">
                    <li><span>Plaatsen</span><b>€ 0</b></li>
                    <li><span>Succesfee ({{ $percent($first['percent']) }})</span><b>{{ $whole((int) round(5000 * $first['percent'])) }}</b></li>
                    <li><span>Jij houdt over</span><b class="d-fc-blue">{{ $whole((int) round(500000 - 5000 * $first['percent'])) }}</b></li>
                </ul>
            </div>
            <div class="d-fc p2 is-dark">
                <span class="d-fc-k">Opgeld voor kopers</span>
                <span class="d-fc-v" style="font-size:40px">€ 0</span>
                <span class="d-fc-k">Wat je biedt, is wat je betaalt.</span>
            </div>
            <div class="d-fc p3">
                <div class="d-fc-row">
                    <span class="d-fc-ic is-ok d-fc-pop"><x-v4.icon name="check" :size="18" stroke="2.6" /></span>
                    <div><span class="d-fc-t">Niet verkocht?</span><span class="d-fc-k">Dan betaal je niets en plaats je opnieuw.</span></div>
                </div>
            </div>
        </div>
    </x-slot:actions>

    {{-- Het witte vel over de kop, zoals op de home: de succesfee en de rekenhulp. --}}
    <section class="d-lots-sheet d-pr-sheet" aria-labelledby="fees"
             x-data="{ price: 5000, rate: 0, rates: {{ Js::from($rates) }}, get percent() { return this.rates[this.rate].percent; }, get fee() { return Math.round(this.price * this.percent) / 100; }, euro(value) { return '€ ' + value.toLocaleString('nl-NL', { maximumFractionDigits: 2 }); } }">
        <div class="d-sec-head">
            <div>
                <span class="d-pill">Voor verkopers</span>
                <h2 id="fees">De succesfee.</h2>
            </div>
            <p class="d-sec-lead">De fee staat vooraf per kavel in de kostenopbouw en wordt alleen ingehouden op een geslaagde verkoop. Over de fee geldt btw.</p>
        </div>

        @if ($usesTiers)
            {{-- De staffel: hoe meer omzet op Aucvy in de laatste twaalf maanden, hoe lager het tarief. --}}
            <div class="d-rate-grid">
                <div class="d-rate is-first">
                    <strong>Je begint op</strong>
                    <b>{{ $percent($first['percent']) }}</b>
                    <span class="note">bij verkoop</span>
                    <p>Voor elk bedrijf dat start, tot {{ $whole((int) PlatformFacts::feeTiers()[0]['up_to_cents']) }} omzet op Aucvy. Geen abonnement, geen plaatsingskosten.</p>
                </div>
                <div class="d-rate is-dark">
                    <strong>Het zakt met je omzet</strong>
                    <b>{{ $percent($rates[2]['percent'] ?? $last['percent']) }}</b>
                    <span class="note">bijvoorbeeld {{ mb_strtolower($rates[2]['label'] ?? $last['label']) }}</span>
                    <p>Gaat je omzet op Aucvy over een grens, dan zakt je tarief direct. Op 1 januari zetten we het op de trede van je omzet van dat jaar.</p>
                </div>
                <div class="d-rate">
                    <strong>Het laagste tarief</strong>
                    <b>{{ $percent($last['percent']) }}</b>
                    <span class="note">bij verkoop</span>
                    <p>Voor curatoren, leasemaatschappijen en andere grote partijen met een doorlopende stroom.</p>
                </div>
            </div>

            <details class="d-rate-all">
                <summary>Bekijk de hele staffel <x-v4.icon name="chevron-down" :size="15" stroke="2.4" /></summary>
                <ul class="d-tiers">
                    @foreach ($rates as $rate)
                        <li><span>{{ $rate['label'] }} omzet in twaalf maanden</span><strong>{{ $percent($rate['percent']) }}</strong></li>
                    @endforeach
                </ul>
                <p class="d-hint">Het tarief ligt vast op het moment van verkoop en wordt nooit achteraf verrekend.</p>
            </details>
        @else
            <div class="d-rate-grid">
                @foreach ($rates as $index => $rate)
                    <div class="d-rate{{ $index === 1 ? ' is-dark' : '' }}">
                        <strong>{{ $rate['label'] }}</strong>
                        <b>{{ $percent($rate['percent']) }}</b>
                        <span class="note">bij verkoop</span>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- De rekenhulp: links de keuzes als pillen, rechts de uitkomst als donkere kaart. --}}
        <div class="d-pr-calc">
            <div>
                <h3 class="d-pr-calc-title">Reken het zelf uit</h3>
                <span class="d-calc-label">Verkoopprijs</span>
                <div class="d-chips" role="group" aria-label="Verkoopprijs">
                    @foreach ([1000, 5000, 15000, 50000] as $amount)
                        <button type="button" class="d-chip" :class="price === {{ $amount }} && 'is-on'" :aria-pressed="price === {{ $amount }}" @click="price = {{ $amount }}">{{ $whole($amount * 100) }}</button>
                    @endforeach
                </div>
                <span class="d-calc-label" style="margin-top:20px">{{ $usesTiers ? 'Je omzet op Aucvy in twaalf maanden' : 'Plan' }}</span>
                <div class="d-chips" role="group" aria-label="{{ $usesTiers ? 'Omzet' : 'Plan' }}">
                    @foreach ($rates as $index => $rate)
                        <button type="button" class="d-chip" :class="rate === {{ $index }} && 'is-on'" :aria-pressed="rate === {{ $index }}" @click="rate = {{ $index }}">{{ $rate['label'] }}</button>
                    @endforeach
                </div>
            </div>
            <div class="d-pr-result" aria-live="polite">
                <span class="d-pr-result-k">Bij een verkoop van <b x-text="euro(price)">{{ $whole(500000) }}</b></span>
                <ul>
                    <li><span>Plaatsen</span><b>€ 0</b></li>
                    <li><span x-text="'Succesfee (' + percent.toString().replace('.', ',') + '%)'">Succesfee ({{ $percent($first['percent']) }})</span><b x-text="euro(fee)">{{ $whole((int) round(5000 * $first['percent'])) }}</b></li>
                </ul>
                <div class="d-pr-result-total"><span>Jij houdt over</span><b x-text="euro(price - fee)">{{ $whole((int) round(500000 - 5000 * $first['percent'])) }}</b></div>
                <p>Rekenvoorbeeld, nog zonder de btw over de fee.</p>
            </div>
        </div>
    </section>

    {{-- Voor kopers: de kostenopbouw als tijdlijn, in de volgorde waarin hij bij de kavel staat. --}}
    <section class="d-home-facts d-bleed" id="kopers" aria-labelledby="buyers">
        <div class="d-sec-head">
            <div>
                <span class="d-pill is-dark">Voor kopers</span>
                <h2 id="buyers">Wat je ziet, is <span class="g">wat je betaalt.</span></h2>
            </div>
            <p class="d-sec-lead">Geen opgeld. Bod, btw-regeling{{ $adminFee > 0 ? ', administratiekosten' : '' }} en eventueel transport staan bij elkaar vóórdat je biedt.</p>
        </div>
        <ol @class(['d-facts-line', 'is-text', 'is-three' => count($buyerCosts) === 3])>
            @foreach ($buyerCosts as [$icon, $moment, $costTitle, $text])
                <li>
                    <span class="d-facts-node" aria-hidden="true"><x-v4.icon :name="$icon" :size="18" stroke="2.2" /></span>
                    <span class="d-facts-when">{{ $moment }}</span>
                    <b>{{ $costTitle }}</b>
                    <p>{{ $text }}</p>
                </li>
            @endforeach
        </ol>
        <p class="d-pr-borg">
            <span class="ic" aria-hidden="true"><x-v4.icon name="shield-check" :size="18" stroke="2.2" /></span>
            <span><strong>Borg boven {{ $borg }}.</strong> Bij een bod boven {{ $borg }} vraagt het platform een reservering als zekerheid dat de winnaar betaalt. Wie niet wint, krijgt de borg direct na de hamerslag terug.</span>
        </p>
        <div class="d-facts-actions">
            <a class="btn btn-primary" href="{{ route('lots.index') }}">Bekijk de veilingen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            <a class="btn btn-outline-white" href="{{ route('assurance') }}">Lees hoe zekerheid werkt</a>
        </div>
    </section>

    {{-- Inbegrepen: wat bij de succesfee zit, als tegels zoals op de home. --}}
    <section class="d-sec d-pr-included" aria-labelledby="sellers">
        <div class="d-sec-head">
            <div>
                <span class="d-pill">Inbegrepen</span>
                <h2 id="sellers">Alles inbegrepen, tot de uitbetaling.</h2>
            </div>
            <p class="d-sec-lead">Ivy herkent, schrijft en waardeert; de betaling loopt via het platform; de uitbetaling volgt na de houdtermijn.</p>
        </div>
        <div class="d-sure-grid">
            <article class="d-sure-tile is-third">
                <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="sparkles" :size="22" stroke="2" /></span>
                <h3>Ivy inbegrepen</h3>
                <p>Herkennen uit foto's, de advertentietekst en de waarde-indicatie zitten erbij voor elke verkoper. Geen extra kosten per kavel.</p>
            </article>
            <article class="d-sure-tile is-third">
                <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="banknote" :size="22" stroke="2" /></span>
                <h3>Betaling via het platform</h3>
                <p>De koper betaalt aan het platform. Na levering en een houdtermijn van {{ $houdtermijn }} uur zonder melding wordt het bedrag minus de fee vrijgegeven voor uitbetaling.</p>
            </article>
            <article class="d-sure-tile is-third is-dark">
                <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="refresh" :size="22" stroke="2" /></span>
                <h3>Niet verkocht, geen kosten</h3>
                <p>Haalt een kavel de reserveprijs niet of blijft hij zonder bod, dan betaal je niets en plaats je hem opnieuw.</p>
            </article>
        </div>
        <p class="d-pr-later"><strong>Later meer.</strong> Pakketten met extra zichtbaarheid en Ivy Boost volgen; die prijzen zijn nog niet vastgesteld. Tot die tijd geldt alleen de succesfee.</p>
        <div class="d-sure-actions">
            <a class="btn btn-primary" href="{{ route('sell') }}">Kavel plaatsen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            <a class="btn btn-ghost" href="{{ route('business') }}">Zakelijk verkopen</a>
        </div>
    </section>

    <x-marketing.cta />
</x-layouts.public>
