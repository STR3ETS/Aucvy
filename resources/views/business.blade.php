@php
    $team = [
        ['ivy', 'Ivy', 'Coördineert, herkent en adviseert.'],
        ['atlas', 'Atlas', 'Waarde-indicaties en marktdata.'],
        ['nova', 'Nova', 'Advertentietekst en promotie.'],
        ['finn', 'Finn', 'Prijsadvies en verkoopvorm.'],
        ['flow', 'Flow', 'Transport en planning.'],
        ['lex', 'Lex', 'Documenten en voorwaarden.'],
    ];
    $situations = [
        ['zakelijk-stroom.jpg', 'Doorlopende stroom', 'Vervangen materieel, retouren of overtollige voorraad. Plaats per kavel of in series, met vaste afspraken over vorm en planning.'],
        ['zakelijk-sluiting.jpg', 'Verhuizing of sluiting', 'Een complete inventaris in één keer. Ivy herkent per object, Nova schrijft, Atlas waardeert. Jij keurt goed.'],
        ['zakelijk-liquidatie.jpg', 'Liquidatie', 'Snel en controleerbaar: afslag of veiling met een duidelijke bodem, de biedhistorie vastgelegd, uitbetaling na de houdtermijn.'],
    ];
    $checks = [
        ['KVK-controle en verificatie', 'Identiteit en de KVK-inschrijving, vóór een kavel live kan.'],
        ['Kostenopbouw vooraf', 'Bod, transport en btw-regeling staan bij elkaar vóórdat een koper biedt.'],
        ['Houdtermijn op uitbetaling', 'Je ontvangt het geld nadat de koper heeft kunnen controleren.'],
        ['Geschilroute met bemiddeling', 'Een melding binnen de termijn, jouw reactie met eigen bewijs, een medewerker die beoordeelt.'],
        ['Biedhistorie vastgelegd', 'Elk bod krijgt een volgnummer en blijft controleerbaar bewaard.'],
        ['Trust Index op je profiel', 'Afgeronde transacties, documentkwaliteit en levering bouwen je score op.'],
    ];
    $registerUrl = route('register', ['soort' => 'zakelijk']);
@endphp

<x-layouts.public title="Zakelijk" eyebrow="Zakelijk verkopen"
    meta-title="Zakelijk verkopen: inventaris en liquidaties · Aucvy"
    description="Voor bedrijven met doorlopende inventaris, overtollig materieel of een liquidatie. Veil alles in één veiling met één sluitschema en één bezichtiging."
    intro="Voor bedrijven met een doorlopende stroom aan inventaris, overtollig materieel of een liquidatie. Ivy coördineert en jij houdt de regie.">
    <x-slot:headline>Een verkoopteam dat <span class="g">nooit slaapt.</span></x-slot:headline>
    <x-slot:lead>
        <p style="margin:0">Voor bedrijven met een doorlopende stroom aan inventaris, overtollig materieel of een liquidatie. Ivy coördineert en jij houdt de regie.</p>
        <div class="page-actions" style="margin-top:18px">
            <a class="btn btn-primary" href="{{ $registerUrl }}">Zakelijk account aanmaken <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            <a class="btn btn-outline-white" href="{{ route('sell') }}">Kavel plaatsen</a>
        </div>
        <div class="d-hero-trust">
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Gratis</b>&nbsp;plaatsen</span>
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Alleen betalen</b>&nbsp;bij verkoop</span>
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Alleen</b>&nbsp;voor bedrijven</span>
        </div>
    </x-slot:lead>
    <x-slot:actions>
        {{-- Zwevende kaarten: een inventaris die Ivy verwerkt, het team en een uitbetaling. Ter illustratie. --}}
        <div class="d-floats" aria-hidden="true">
            <div class="d-fc p1">
                <div class="d-fc-sb"><span class="d-fc-k">Inventaris uploaden</span><span class="d-fc-pill is-live">Bezig</span></div>
                <span class="d-fc-t" style="margin-top:6px">32 kavels uit een liquidatie</span>
                <div class="d-fc-bar" style="--w:75%"><i></i></div>
                <div class="d-fc-sb" style="margin-top:8px"><span class="d-fc-k">Ivy verwerkt</span><b>24 van 32</b></div>
                <div class="d-fc-chips"><span>Ivy herkent</span><span>Atlas waardeert</span><span>Nova schrijft</span></div>
            </div>
            <div class="d-fc p2 is-dark">
                <div class="d-fc-faces">
                    @foreach ($team as [$slug])
                        <img src="{{ asset('images/agents/'.$slug.'.jpg') }}" alt="">
                    @endforeach
                </div>
                <span class="d-fc-t" style="margin-top:10px">Zes specialisten</span>
                <span class="d-fc-k">Jij keurt goed, zij doen de rest.</span>
            </div>
            <div class="d-fc p3">
                <div class="d-fc-row">
                    <span class="d-fc-ic is-ok d-fc-pop"><x-v4.icon name="banknote" :size="18" stroke="2.2" /></span>
                    <div><span class="d-fc-k">Uitbetaling vrijgegeven</span><span class="d-fc-v">€ 18.450</span></div>
                </div>
            </div>
        </div>
    </x-slot:actions>

    {{-- Het witte vel over de kop, zoals op de home: voor wie Zakelijk is. --}}
    <section class="d-lots-sheet d-biz-sheet" id="situaties" aria-labelledby="biz-for">
        <div class="d-sec-head">
            <div>
                <span class="d-pill">Voor wie</span>
                <h2 id="biz-for">Drie situaties, één aanpak.</h2>
            </div>
            <p class="d-sec-lead">Of het nu om één machine gaat of om een complete inventaris: jij levert foto's en het akkoord, het team doet de rest.</p>
        </div>
        <div class="d-biz-cases">
            @foreach ($situations as $index => [$image, $title, $text])
                <article class="d-biz-case">
                    <span class="pic"><img src="{{ asset('images/design/'.$image) }}" alt="" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" width="760" height="420"></span>
                    <div>
                        <span class="d-sure-tag">{{ ['Doorlopend', 'Eenmalig', 'Met haast'][$index] ?? 'Zakelijk' }}</span>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- In drie stappen: als tijdlijn, zoals de afspraken op de home. --}}
    <section class="d-home-facts d-bleed" aria-labelledby="biz-steps">
        <div class="d-sec-head">
            <div>
                <span class="d-pill is-dark">In drie stappen</span>
                <h2 id="biz-steps">Zo word je <span class="g">verkoper.</span></h2>
            </div>
            <p class="d-sec-lead">Een zakelijk account is zo aangemaakt; de controle volgt bij de verificatie.</p>
        </div>
        <ol class="d-facts-line is-text is-three">
            @foreach ([
                ['building', 'Stap 1', 'Maak een zakelijk account aan', 'Met je bedrijfsnaam en KVK-nummer. Een concept dat je al maakte, blijft bewaard.'],
                ['badge-check', 'Stap 2', 'Rond de verificatie af', 'KVK-inschrijving, identiteit van de bevoegde persoon en je zakelijke rekening voor uitbetalingen.'],
                ['upload', 'Stap 3', 'Plaats je eerste kavel', 'Ivy neemt het vanaf de foto over. Zonder jouw akkoord gaat er niets live.'],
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
            <a class="btn btn-primary" href="{{ $registerUrl }}">Zakelijk account aanmaken <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            <a class="btn btn-outline-white" href="{{ route('selling.guide') }}">Bekijk de verkooproute</a>
        </div>
    </section>

    {{-- Het team: dezelfde cirkel om Aucvy als op de home. --}}
    <x-marketing.brain id="team" pill="Het team" title="Zes specialisten, één coördinator."
        lead="Ivy verdeelt het werk en meldt alleen wat je moet weten. Elke stap is terug te zien in je dashboard." />

    {{-- Eerlijk vergeleken. --}}
    <section class="d-sec d-bleed d-band-white d-pad" aria-labelledby="biz-compare">
        <div class="d-sec-head">
            <div>
                <span class="d-pill">Eerlijk vergeleken</span>
                <h2 id="biz-compare">Opkoper, zelf adverteren of veilen?</h2>
            </div>
            <p class="d-sec-lead">Elke route heeft zijn moment. Zo zie je per vraag wat je inlevert en wat je ervoor terugkrijgt.</p>
        </div>
        <x-marketing.compare />
    </section>

    {{-- Tarieven: wat je betaalt, als drie tegels. --}}
    <section class="d-sec d-band-grey d-bleed d-pad" id="tarieven" aria-labelledby="biz-plans">
        <div class="d-sec-head">
            <div>
                <span class="d-pill">Tarieven</span>
                <h2 id="biz-plans">Alleen betalen bij resultaat.</h2>
            </div>
            <p class="d-sec-lead">De succesfee staat vooraf per kavel in de kostenopbouw. Een afwijkende afspraak voor grote volumes leggen we vast op je bedrijfsprofiel.</p>
        </div>
        <div class="d-sure-grid">
            <article class="d-sure-tile is-third">
                <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="upload" :size="22" stroke="2" /></span>
                <h3>Plaatsen</h3>
                <p>Geen abonnement en geen plaatsingskosten. Ivy en het team zitten erbij.</p>
                <p class="d-sure-big"><b>€ 0</b><span>per kavel</span></p>
            </article>
            <article class="d-sure-tile is-third">
                <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="refresh" :size="22" stroke="2" /></span>
                <h3>Niet verkocht</h3>
                <p>Haalt een kavel de reserveprijs niet of blijft hij zonder bod, dan plaats je hem opnieuw.</p>
                <p class="d-sure-big"><b>€ 0</b><span>geen kosten</span></p>
            </article>
            <article class="d-sure-tile is-third is-dark">
                <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="banknote" :size="22" stroke="2" /></span>
                <h3>Verkocht</h3>
                <p>Alleen over een geslaagde verkoop betaal je een succesfee. Hoe meer omzet, hoe lager het tarief.</p>
                <p class="d-sure-big"><b>Succesfee</b><span>vooraf zichtbaar per kavel</span></p>
            </article>
        </div>
        <div class="d-sure-actions">
            <a class="btn btn-primary" href="{{ route('pricing') }}">Bekijk de prijzen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            <a class="btn btn-ghost" href="{{ $registerUrl }}">Zakelijk account aanmaken</a>
        </div>
    </section>

    {{-- Zekerheid voor bedrijven: zes tegels met een pictogram. --}}
    <section class="d-sec d-bleed d-band-white d-pad" id="zekerheid" aria-labelledby="biz-trust">
        <div class="d-sec-head">
            <div>
                <span class="d-pill">Zekerheid</span>
                <h2 id="biz-trust">Wat er geregeld is.</h2>
            </div>
            <p class="d-sec-lead">Zes dingen die vaststaan voor elk bedrijf dat via Aucvy verkoopt.</p>
        </div>
        <div class="d-sure-grid">
            @foreach ($checks as $index => [$title, $text])
                <article @class(['d-sure-tile', 'is-third', 'is-dark' => $index === 0])>
                    <span class="d-sure-ic" aria-hidden="true"><x-v4.icon :name="['badge-check', 'file-text', 'clock', 'handshake', 'layers', 'trending-up'][$index] ?? 'check'" :size="22" stroke="2" /></span>
                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                </article>
            @endforeach
        </div>
        <div class="d-sure-actions">
            <a class="btn btn-primary" href="{{ route('assurance') }}">Lees hoe zekerheid werkt <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            <a class="btn btn-ghost" href="{{ route('faq') }}">Veelgestelde vragen</a>
        </div>
    </section>

    <x-marketing.cta text="Maak een zakelijk account aan, rond de verificatie af en plaats je eerste kavel."
        primary="Zakelijk account aanmaken" :primary-url="$registerUrl">
        Klaar om <span class="g">te beginnen?</span>
    </x-marketing.cta>
</x-layouts.public>
