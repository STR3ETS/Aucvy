@use('App\Support\Money\Money')
@use('App\Support\PlatformFacts')

@php
    // De belofte met deadlines (13.6): deze getallen komen uit dezelfde
    // config die orders:advance afdwingt. Verandert de termijn, dan verandert
    // deze pagina automatisch mee - tekst en code kunnen niet uiteenlopen.
    $melden = (int) config('aucvy.orders.dispute_window_hours');
    $reageren = (int) config('aucvy.orders.seller_response_hours');
    $betalen = (int) config('aucvy.orders.payment_deadline_hours');
    $borgCents = (int) config('aucvy.deposit.threshold_cents');
    $borg = '€ '.number_format($borgCents / 100, 0, ',', '.');
    $adminFee = (int) PlatformFacts::all()['admin_fee_cents'];
    $faqIvy = \App\Ivy\Chat\IvyFlags::on('ivy.enabled');

    $questions = [
        ['Wanneer moet ik betalen?', 'Binnen '.$betalen.' uur na de hamerslag. Betaal je niet, dan vervalt de koop automatisch.'],
        ['Wanneer krijgt de verkoper zijn geld?', 'Na levering loopt eerst de meldtermijn van '.$melden.' uur. Geen melding? Dan komt de uitbetaling vrij. Loopt er een geschil, dan staat de uitbetaling stil tot het is afgehandeld.'],
        ['Waarom moet ik me verifiëren voor ik bied?', 'Geen nepbiedingen en geen wanbetaling: iedereen die biedt is echt en aanspreekbaar. Rondkijken en volgen kan zonder verificatie.'],
        ['Wat gebeurt er met een borg?', 'Boven '.Money::format($borgCents).' vragen we een reservering vóór je eerste bod. Win je niet, dan komt hij direct vrij; win je wel, dan komt hij vrij zodra je betaling binnen is.'],
    ];
@endphp

{{--
    Zekerheid in de stijl van de home: wat vaststaat als tegels met bewijs in
    het witte vel, met eerlijk eronder wat er nog niet is; de geschilroute als
    tijdlijn; de vragen met Ivy ernaast.
--}}
<x-layouts.public title="Zekerheid" eyebrow="Zekerheid"
    meta-title="Zekerheid bij zakelijk kopen en verkopen · Aucvy"
    description="Wat er bij elke kavel op Aucvy vaststaat: geverifieerde verkopers, alle kosten vooraf en vaste termijnen voor betalen, melden en uitbetalen."
    intro="Wat er bij elke kavel vaststaat, met de termijnen erbij. En wat er nog niet is.">
    <x-slot:headline>Bij elke kavel <span class="g">geregeld.</span></x-slot:headline>
    <x-slot:lead>
        <p style="margin:0">Wat er bij elke kavel vaststaat, met de termijnen erbij. En wat er nog niet is.</p>
        <div class="page-actions" style="margin-top:18px">
            <a class="btn btn-primary" href="{{ route('lots.index') }}">Naar de veilingen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            <a class="btn btn-outline-white" href="#misgaat">Als het misgaat</a>
        </div>
        <div class="d-hero-trust">
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Verkopers</b>&nbsp;gecontroleerd</span>
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Kosten</b>&nbsp;vóór het bieden</span>
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Een mens</b>&nbsp;beoordeelt</span>
        </div>
    </x-slot:lead>
    <x-slot:actions>
        {{-- Zwevende kaarten: een gecontroleerde verkoper, de termijnen uit de instellingen en een melding die een mens beoordeelt. --}}
        <div class="d-floats" aria-hidden="true">
            <div class="d-fc p1">
                <div class="d-fc-row">
                    <span class="d-fc-ic is-deep"><x-v4.icon name="shield-check" :size="18" stroke="2.2" /></span>
                    <div><span class="d-fc-t">Verkoper gecontroleerd</span><span class="d-fc-k">Voordat een kavel live gaat</span></div>
                </div>
                <ul class="d-fc-list">
                    <li><span>KVK-inschrijving</span><b class="d-fc-ok">Klopt</b></li>
                    <li><span>Identiteit</span><b class="d-fc-ok">Klopt</b></li>
                    <li><span>Zakelijke rekening</span><b class="d-fc-ok">Klopt</b></li>
                </ul>
            </div>
            <div class="d-fc p2 is-dark">
                <span class="d-fc-k">De termijnen</span>
                <ul class="d-fc-list">
                    <li><span>Betalen</span><b>{{ $betalen }} u</b></li>
                    <li><span>Melden</span><b>{{ $melden }} u</b></li>
                    <li><span>Reactie verkoper</span><b>{{ $reageren }} u</b></li>
                    <li><span>Borg vanaf</span><b>{{ $borg }}</b></li>
                </ul>
            </div>
            <div class="d-fc p3">
                <div class="d-fc-row">
                    <span class="d-fc-ic d-fc-pop"><x-v4.icon name="users" :size="18" stroke="2.2" /></span>
                    <div><span class="d-fc-t">Een medewerker beoordeelt</span><span class="d-fc-k">De uitbetaling staat stil tot er een uitkomst is.</span></div>
                </div>
            </div>
        </div>
    </x-slot:actions>

    {{-- Het witte vel over de kop, zoals op de home: vier dingen die vaststaan, elk met een stukje bewijs. --}}
    <section class="d-lots-sheet d-zk-sheet" aria-labelledby="vast">
        <div class="d-sec-head">
            <div>
                <span class="d-pill">Wat vaststaat</span>
                <h2 id="vast">Vier dingen die altijd kloppen.</h2>
            </div>
            <p class="d-sec-lead">Voor wie koopt en voor wie verkoopt. Bij elke kavel, zonder uitzondering.</p>
        </div>

        <div class="d-sure-grid">
            <article class="d-sure-tile is-dark is-wide">
                <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="badge-check" :size="22" stroke="2" /></span>
                <h3>Verkoper gecontroleerd</h3>
                <p>Identiteit en de KVK-inschrijving, vóór een kavel live kan. Wie verkoopt, is een echt bedrijf.</p>
                <ul class="d-sure-rows">
                    @foreach (['KVK-inschrijving', 'Identiteit', 'Zakelijke rekening'] as $check)
                        <li><span>{{ $check }}</span><b><x-v4.icon name="check" :size="12" stroke="3.2" /> Gecontroleerd</b></li>
                    @endforeach
                </ul>
            </article>

            <article class="d-sure-tile is-narrow">
                <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="file-text" :size="22" stroke="2" /></span>
                <h3>Kosten vóór het bieden</h3>
                <p>De volledige kostenopbouw staat op de kavelpagina: hetzelfde bedrag dat je straks betaalt.</p>
                <ul class="d-sure-rows">
                    <li><span>Btw-regeling</span><b>marge of 21%</b></li>
                    @if ($adminFee > 0)
                        <li><span>Administratiekosten</span><b>{{ Money::format($adminFee) }}</b></li>
                    @endif
                    <li><span>Opgeld</span><b>€ 0</b></li>
                </ul>
            </article>

            <article class="d-sure-tile is-narrow">
                <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="eye" :size="22" stroke="2" /></span>
                <h3>Bezichtiging mogelijk</h3>
                <p>Waar de verkoper dat aanbiedt, plan je een kijkmoment vóór je biedt. Het staat bij de kavel.</p>
                <ul class="d-sure-rows">
                    <li><span>Kijkmoment</span><b>als de verkoper het aanbiedt</b></li>
                    <li><span>Ophalen</span><b>gratis</b></li>
                </ul>
            </article>

            <article class="d-sure-tile is-wide">
                <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="gavel" :size="22" stroke="2" /></span>
                <h3>Biedhistorie vastgelegd</h3>
                <p>Elk bod krijgt een volgnummer en blijft controleerbaar bewaard.</p>
                <ul class="d-sure-rows">
                    <li><span>Elk bod</span><b>een eigen volgnummer</b></li>
                    <li><span>Een bod</span><b>is bindend</b></li>
                    <li><span>Bod in de laatste minuten</span><b>de veiling verlengt</b></li>
                </ul>
            </article>
        </div>

        {{-- Eerlijk over wat er nog niet is - geen escrow-claim (hfst. 9/18). --}}
        <p class="d-zk-todo">
            <span class="ic" aria-hidden="true"><x-v4.icon name="clock" :size="18" stroke="2.2" /></span>
            <span><strong>Waar we nog aan werken.</strong> Derdengelden-afwikkeling, technische keuring en verzekerd transport. Dat staat hier pas als het er echt is, niet eerder.</span>
        </p>
    </section>

    {{-- Als het misgaat: de geschilroute als tijdlijn, met de termijnen uit de instellingen. --}}
    <section class="d-home-facts d-bleed" id="misgaat" aria-labelledby="misgaat-title">
        <div class="d-sec-head">
            <div>
                <span class="d-pill is-dark">Als het misgaat</span>
                <h2 id="misgaat-title">Vier stappen, <span class="g">met een mens aan het eind.</span></h2>
            </div>
            <p class="d-sec-lead">Elke stap heeft een termijn. Zo weet iedereen waar hij aan toe is.</p>
        </div>
        <ol class="d-facts-line is-text">
            @foreach ([
                ['flag', 'Stap 1', 'Je meldt binnen '.$melden.' uur', 'Na levering. Vanaf dat moment wordt de uitbetaling aan de verkoper aangehouden.'],
                ['message-circle', 'Stap 2', 'Verkoper reageert binnen '.$reageren.' uur', 'Met eigen bewijs.'],
                ['users', 'Stap 3', 'Een medewerker beoordeelt', 'Geen algoritme.'],
                ['file-text', 'Stap 4', 'Uitkomst met motivering', 'Alsnog leveren, een prijscorrectie of terugdraaien.'],
            ] as [$icon, $moment, $stepTitle, $text])
                <li>
                    <span class="d-facts-node" aria-hidden="true"><x-v4.icon :name="$icon" :size="18" stroke="2.2" /></span>
                    <span class="d-facts-when">{{ $moment }}</span>
                    <b>{{ $stepTitle }}</b>
                    <p>{{ $text }}</p>
                </li>
            @endforeach
        </ol>
        <div class="d-facts-actions">
            <a class="btn btn-primary" href="{{ route('how-it-works') }}#kopen">Zo loopt een koop <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            <a class="btn btn-outline-white" href="{{ route('contact') }}">Contact</a>
        </div>
    </section>

    {{-- Vragen: links de kop en Ivy voor wat er niet bij staat, rechts de vragen, zoals op de home. --}}
    <section class="d-sec d-band-grey d-bleed d-home-ask d-zk-ask" id="vragen" aria-labelledby="vragen-title">
        <div class="d-ask-side">
            <span class="d-pill">Vragen</span>
            <h2 id="vragen-title">Veelgestelde vragen</h2>
            <p class="d-sec-lead">Over betalen, uitbetalen, verifiëren en de borg. De termijnen en bedragen komen uit het platform zelf.</p>
            <div class="d-ask-ivy">
                <img src="{{ asset('images/agents/ivy.jpg') }}" alt="" width="52" height="52" loading="lazy">
                <div>
                    <strong>Staat je vraag er niet bij?</strong>
                    <span>{{ $faqIvy ? 'Stel hem aan Ivy, of bekijk alle vragen.' : 'Bekijk alle vragen, of neem contact op.' }}</span>
                </div>
                <div class="d-ask-actions">
                    @if ($faqIvy)
                        <button type="button" class="btn btn-primary" @click="$dispatch('ivy-open')">Vraag het Ivy <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></button>
                        <a class="btn btn-ghost" href="{{ route('faq') }}">Alle vragen</a>
                    @else
                        <a class="btn btn-primary" href="{{ route('faq') }}">Alle vragen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
                        <a class="btn btn-ghost" href="{{ route('contact') }}">Contact</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="d-ask-main">
            <div class="d-ask-list">
                @foreach ($questions as [$question, $answer])
                    {{-- Eén vraag tegelijk open: details met dezelfde naam sluiten elkaar. --}}
                    <details class="d-faq-item" name="zekerheid-faq" @if ($loop->first) open @endif>
                        <summary>{{ $question }}<i aria-hidden="true"><x-v4.icon name="plus" :size="13" stroke="3" /></i></summary>
                        <p>{{ $answer }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <x-marketing.cta text="Waarde-indicaties, de kosten vooraf en zien wat er hot is. Rondkijken en volgen kan zonder verificatie."
        primary="Ontdek de veilingen" :primary-url="route('lots.index')"
        secondary="Hoe bieden werkt" :secondary-url="route('how-it-works').'#kopen'">
        Slim bieden. <span class="g">Weten waar je aan toe bent.</span>
    </x-marketing.cta>
</x-layouts.public>
