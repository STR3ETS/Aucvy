@use('App\Support\Money\Money')
@use('App\Support\PlatformFacts')

@php
    // De termijnen komen uit dezelfde instellingen als de code die ze afdwingt.
    $betalen = (int) config('aucvy.orders.payment_deadline_hours');
    $melden = (int) config('aucvy.orders.dispute_window_hours');
    $reageren = (int) config('aucvy.orders.seller_response_hours');
    $adminFee = (int) PlatformFacts::all()['admin_fee_cents'];

    // Deel 1: het bedrijf dat verkoopt. [clip, label, titel, tekst, jij doet, Aucvy doet]
    $selling = [
        ['verkoop-1', 'Stap 1 · Upload', 'Het begint met een foto', 'Iemand loopt op weg naar de koffie langs de heftruck, pakt zijn telefoon en maakt drie foto\'s. Geen formulier, geen specificatielijst opzoeken. Documenten kunnen later.', 'Een paar foto\'s maken vanaf je telefoon.', 'Bewaart alles als concept.'],
        ['verkoop-2', 'Stap 2 · Ivy herkent', 'Ivy ziet meteen wat het is', 'Elektrische heftruck, 2,5 ton, 3.800 draaiuren, gebruikt en in goede staat. Ivy is voor 82% zeker en zegt er eerlijk bij wat ze niet zeker weet: het bouwjaar. Je hoeft dus niet alles na te lopen, alleen dat ene punt.', 'Nakijken wat Ivy aanwijst.', 'Herkent type, capaciteit en conditie, met een zekerheidsscore.'],
        ['verkoop-3', 'Stap 3 · Advertentie', 'Nova schrijft het op, ook de minder mooie kant', 'Titel, omschrijving en specificaties staan klaar. Nova noemt de accu en de lader, en vermeldt ook de slijtage op de vorken. Eerlijk verkoopt beter en voorkomt gedoe achteraf. Zonder jouw akkoord gaat er niets live.', 'Lezen, aanpassen en goedkeuren.', 'Schrijft de advertentie en de specificaties.'],
        ['verkoop-4', 'Stap 4 · Waarde-indicatie', 'Atlas onderbouwt wat hij waard is', 'Niet één mooi getal, maar een range: € 9.500 tot € 12.000, op basis van 14 vergelijkbare verkopen, met zekerheid midden. Een range, geen belofte. De markt bepaalt straks de prijs, maar jij weet nu waar je staat.', 'De bron bekijken en je prijs bepalen.', 'Zoekt vergelijkbare verkopen en toont de bron.'],
        [null, 'Stap 5 · Verkoopvorm', 'Jij kiest hoe je verkoopt', 'Veiling als de markt de prijs mag bepalen. Afslag als het snel moet: de prijs daalt in stappen en wie afmijnt, koopt. Koop direct bij een vaste prijs. Dit bedrijf wil de hal leeg en kiest afslag.', 'De vorm kiezen en je bodemprijs instellen.', 'Laat zien wat elke vorm betekent; de keuze blijft bij jou.'],
        ['verkoop-6', 'Stap 6 · Verkocht', 'Afgemijnd, en dan pas betaald krijgen', 'De prijs start op € 10.500 en daalt. Bij € 9.750 slaat iemand toe. De koper betaalt aan het platform en het transport wordt ingepland. Het geld komt vrij na de houdtermijn, als de koper heeft kunnen controleren of alles klopt.', 'De overdracht afstemmen met de koper.', 'Regelt de betaling en de uitbetaling na de houdtermijn.'],
    ];

    // Deel 2: het bedrijf dat koopt.
    $buying = [
        ['koop-1', 'Stap 1 · Zoeken', 'Gewoon zeggen wat je zoekt', '"Elektrische heftruck van 2 à 3 ton, in de buurt van Nijmegen." Ivy zet die zin om in filters die je zelf kunt corrigeren. Een paar tellen later staat hij op het scherm.', 'Zoeken in je eigen woorden.', 'Maakt er filters van en toont passende kavels.'],
        ['koop-2', 'Stap 2 · Bekijken', 'Eerst weten, dan bieden', 'Foto\'s, specificaties en de waarde-indicatie staan bij elkaar. En de volledige kostenopbouw: geen opgeld, wel de btw-regeling'.($adminFee > 0 ? ', '.Money::format($adminFee).' administratiekosten per bestelling' : '').' en het transport als je dat wilt. Het bedrag dat je daar ziet, is het bedrag dat je straks betaalt. Twijfel je? Waar het kan, plan je een kijkmoment.', 'Vergelijken en eventueel komen kijken.', 'Zet alle kosten klaar vóórdat je biedt.'],
        ['koop-3', 'Stap 3 · Afmijnen', 'De prijs daalt, jij beslist', '€ 10.500. € 10.250. € 10.000. Wachten kan een mooiere prijs opleveren, maar iemand anders kan je voor zijn. Bij € 9.750 sleep je de knop opzij. Slepen in plaats van klikken, zodat je nooit per ongeluk koopt. Bij een veiling bied je tot je maximum en biedt het platform automatisch voor je mee.', 'Bewust bevestigen; een bod is bindend.', 'Legt elk bod vast met een volgnummer.'],
        ['koop-4', 'Stap 4 · Betalen en ophalen', 'Pas als het klopt, krijgt de verkoper zijn geld', 'Je betaalt binnen '.$betalen.' uur, aan het platform. Daarna regel je transport of haal je zelf op. Na levering heb je '.$melden.' uur om te controleren en iets te melden. Geen melding? Dan komt de uitbetaling vrij. En de heftruck rijdt weer.', 'Betalen, ophalen en controleren.', 'Houdt de uitbetaling vast tijdens de meldtermijn.'],
    ];
@endphp

{{--
    Hoe het werkt (ontwerp van november): het verhaal van één heftruck, eerst
    van de kant van het bedrijf dat verkoopt en dan van het bedrijf dat koopt.
    Elke stap heeft een korte clip, wat jij doet en wat Aucvy doet. De
    termijnen komen uit de instellingen; de heftruck en de bedragen zijn een
    voorbeeld.
--}}
<x-layouts.public title="Hoe het werkt" eyebrow="Hoe het werkt" heading="Het verhaal van één heftruck"
    meta-title="Hoe werkt Aucvy? Zakelijk kopen en verkopen · Aucvy"
    description="Zo werkt Aucvy: foto's uploaden, Ivy schrijft de advertentie en schat de waarde, kopers bieden, en daarna betalen, ophalen of laten bezorgen."
    intro="Hij staat stil in een hal in Nijmegen. Een ander bedrijf kan hem net goed gebruiken. Zo komen ze op Aucvy bij elkaar.">
    <x-slot:lead>
        <p style="margin:0">Hij staat stil in een hal in Nijmegen. Een ander bedrijf kan hem net goed gebruiken. Zo komen ze op Aucvy bij elkaar.</p>
        <div class="page-actions" style="margin-top:18px">
            <a class="btn btn-primary" href="#reis">Ik wil verkopen <x-v4.icon name="arrow-down" :size="15" stroke="2.4" /></a>
            <a class="btn btn-outline-white" href="#kopen">Ik wil kopen</a>
        </div>
        <div class="d-hero-trust">
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Begin</b>&nbsp;met één foto</span>
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Ivy</b>&nbsp;doet het uitzoekwerk</span>
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Geen opgeld</b>&nbsp;voor kopers</span>
        </div>
    </x-slot:lead>
    <x-slot:actions>
        {{-- Zwevende kaarten: de heftruck van foto tot verkoop, met de cijfers uit het verhaal. Ter illustratie. --}}
        <div class="d-floats" aria-hidden="true">
            <div class="d-fc p1">
                <img class="d-fc-img" src="https://images.pexels.com/photos/29491402/pexels-photo-29491402.jpeg?auto=compress&cs=tinysrgb&w=600&h=300&fit=crop" alt="">
                <div class="d-fc-sb"><span class="d-fc-t">3 foto's geüpload</span><span class="d-fc-pill">Concept</span></div>
            </div>
            <div class="d-fc p2 is-dark">
                <div class="d-fc-row">
                    <img class="d-fc-face" src="{{ asset('images/agents/ivy.jpg') }}" alt="">
                    <div><span class="d-fc-k">Ivy herkent</span><span class="d-fc-t">Elektrische heftruck, 2,5 ton</span></div>
                </div>
                <div class="d-fc-bar" style="--w:82%"><i></i></div>
                <span class="d-fc-k" style="margin-top:8px">82% zeker, bouwjaar nog nakijken</span>
            </div>
            <div class="d-fc p3">
                <div class="d-fc-row">
                    <span class="d-fc-ic is-ok d-fc-pop"><x-v4.icon name="gavel" :size="18" stroke="2.2" /></span>
                    <div><span class="d-fc-k">Afgemijnd voor</span><span class="d-fc-v">€ 9.750</span></div>
                </div>
            </div>
        </div>
    </x-slot:actions>

    {{-- Het witte vel over de kop, zoals op de home: kies je route. --}}
    <section class="d-lots-sheet d-hw-sheet" aria-labelledby="kanten-title">
        <div class="d-sec-head">
            <div>
                <span class="d-pill">Twee kanten</span>
                <h2 id="kanten-title">Eén heftruck, twee bedrijven.</h2>
            </div>
            <p class="d-sec-lead">Volg hem van de foto in de hal tot hij bij het volgende bedrijf weer rijdt. De heftruck, de plaats en de bedragen zijn een voorbeeld.</p>
        </div>
        <div class="d-hw-routes">
            @foreach ([['reis', 'upload', 'Ik wil verkopen', 'Van een paar foto\'s naar geld op je rekening, zonder zelf alles uit te zoeken.', $selling, false], ['kopen', 'search', 'Ik wil kopen', 'Van een zin in je eigen woorden naar een machine die weer draait.', $buying, true]] as [$anchor, $icon, $routeTitle, $routeText, $routeSteps, $isDark])
                <a @class(['d-hw-route', 'is-dark' => $isDark]) href="#{{ $anchor }}">
                    <span class="d-hw-route-ic" aria-hidden="true"><x-v4.icon :name="$icon" :size="20" stroke="2.2" /></span>
                    <h3>{{ $routeTitle }}</h3>
                    <p>{{ $routeText }}</p>
                    <ol class="d-hw-route-steps">
                        @foreach ($routeSteps as $routeStep)
                            <li>{{ \Illuminate\Support\Str::after($routeStep[1], '· ') }}</li>
                        @endforeach
                    </ol>
                    <span class="d-hw-route-go">{{ count($routeSteps) }} stappen bekijken <x-v4.icon name="arrow-down" :size="15" stroke="2.4" /></span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- De twee delen van het verhaal, elk als aanklikbare stappen die vanzelf doorlopen, met de clip van de stap ernaast
         (homeRoute, zoals "Zo gaat het" op de home). Deel 1 donker, deel 2 licht. --}}
    @foreach ([
        ['reis', 'Deel 1 · Het bedrijf dat verkoopt', 'Een heftruck die niets meer doet', 'Sinds de nieuwe machine er is, staat hij achter in de hal. Hij werkt nog prima en is geld waard, maar verkopen blijft liggen. Want wie gaat dat allemaal uitzoeken?', $selling, [[], ['ivy'], ['nova'], ['atlas'], ['finn'], ['flow']], false],
        ['kopen', 'Deel 2 · Het bedrijf dat koopt', 'Ondertussen zoekt iemand precies deze heftruck', 'Een ander bedrijf heeft er eentje nodig, maar geen nieuwprijs in het budget en geen zin om tien sites af te lopen. Dit is hetzelfde verhaal, van de andere kant.', $buying, [['ivy'], ['atlas'], [], ['flow']], true],
    ] as [$anchor, $part, $title, $lead, $steps, $faces, $isLight])
        <section @class(['d-home-route', 'd-bleed', 'd-hw-part', 'is-light' => $isLight]) id="{{ $anchor }}" aria-labelledby="{{ $anchor }}-title"
                 x-data="homeRoute({{ count($steps) }})" :class="{ 'is-running': auto && seen }">
            <div class="d-home-route-head">
                <div>
                    <span @class(['d-pill', 'is-dark' => ! $isLight])>{{ $part }}</span>
                    <h2 id="{{ $anchor }}-title">{{ $title }}</h2>
                </div>
                <p>{{ $lead }}</p>
            </div>

            <div class="d-home-route-grid">
                <div class="d-home-route-side">
                    <ol class="d-home-route-steps">
                        @foreach ($steps as $index => [$clip, $label, $stepTitle, $text, $you, $we])
                            <li @class(['is-on' => $index === 0]) :class="{ 'is-on': step === {{ $index }}, 'is-done': step > {{ $index }} }"@if ($label === 'Stap 5 · Verkoopvorm') id="vormen"@endif>
                                <button type="button" @click="go({{ $index }})" :aria-expanded="step === {{ $index }}" aria-controls="{{ $anchor }}-scene-{{ $index }}">
                                    <b aria-hidden="true">{{ sprintf('%02d', $index + 1) }}</b>
                                    <span class="t"><strong>{{ $stepTitle }}</strong><span>{{ $label }}</span></span>
                                </button>
                                <div class="more"><div>
                                    <p>{{ $text }}</p>
                                    <div class="d-route-pair">
                                        <div><strong>Jij doet</strong>{{ $you }}</div>
                                        <div><strong>Aucvy doet</strong>{{ $we }}</div>
                                    </div>
                                </div></div>
                                <span class="bar" aria-hidden="true"><i @animationend="next()"></i></span>
                            </li>
                        @endforeach
                    </ol>
                    <div class="d-cta-actions">
                        @if ($anchor === 'reis')
                            <a class="btn btn-primary" href="{{ route('sell') }}">Kavel plaatsen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
                            <a class="btn btn-outline-white" href="{{ route('business') }}">Zakelijk verkopen</a>
                        @else
                            <a class="btn btn-primary" href="{{ route('lots.index') }}">Bekijk de veilingen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
                            <a class="btn btn-ghost" href="{{ route('categories.index') }}">Alle categorieën</a>
                        @endif
                    </div>
                    @if ($anchor === 'reis')
                        <p class="d-route-note"><strong>Verkopen op Aucvy is alleen voor bedrijven.</strong> Een concept maken kan zonder account. Om te publiceren heb je een geverifieerd zakelijk account nodig.</p>
                    @endif
                </div>

                <div class="d-home-route-stage">
                    @foreach ($steps as $index => [$clip, $label, $stepTitle])
                        <div class="scene" id="{{ $anchor }}-scene-{{ $index }}" x-show="step === {{ $index }}" @if ($index !== 0) x-cloak @endif>
                            @if ($clip)
                                <video data-step="{{ $index }}" loop muted playsinline preload="{{ $index === 0 ? 'metadata' : 'none' }}" poster="{{ asset('videos/verhaal/'.$clip.'.jpg') }}" aria-label="{{ $stepTitle }}">
                                    <source src="{{ asset('videos/verhaal/'.$clip.'.mp4') }}" type="video/mp4">
                                </video>
                            @else
                                {{-- Geen clip bij de verkoopvorm: de drie vormen, met de keuze uit het verhaal. --}}
                                <div class="d-hw-forms">
                                    <div><span class="ic" aria-hidden="true"><x-v4.icon name="gavel" :size="18" stroke="2.2" /></span><strong>Veiling</strong><span class="t">De markt bepaalt de prijs.</span></div>
                                    <div class="is-on"><span class="ic" aria-hidden="true"><x-v4.icon name="arrow-down-right" :size="18" stroke="2.2" /></span><strong>Afslag</strong><span class="t">De prijs daalt tot iemand afmijnt.</span><em>Gekozen</em></div>
                                    <div><span class="ic" aria-hidden="true"><x-v4.icon name="shopping-bag" :size="18" stroke="2.2" /></span><strong>Koop direct</strong><span class="t">Een vaste prijs, meteen verkocht.</span></div>
                                </div>
                            @endif
                            <div class="cap">
                                <span class="who">
                                    <span class="faces" aria-hidden="true">
                                        @forelse ($faces[$index] as $face)
                                            <img src="{{ asset('images/agents/'.$face.'.jpg') }}" alt="" width="28" height="28">
                                        @empty
                                            <i><x-v4.icon name="user" :size="14" stroke="2.2" /></i>
                                        @endforelse
                                    </span>
                                    <span><b>Stap {{ $index + 1 }} van {{ count($steps) }}</b> · {{ \Illuminate\Support\Str::after($label, '· ') }}</span>
                                </span>
                                <span class="nav">
                                    <button type="button" @click="go({{ $index - 1 }})" aria-label="Vorige stap"><x-v4.icon name="arrow-left" :size="16" stroke="2.4" /></button>
                                    <button type="button" @click="go({{ $index + 1 }})" aria-label="Volgende stap"><x-v4.icon name="arrow-right" :size="16" stroke="2.4" /></button>
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach

    {{-- Als het misgaat: de geschilroute als tijdlijn, met de termijnen uit de instellingen. --}}
    <section class="d-home-facts d-bleed" id="zekerheid" aria-labelledby="zekerheid-title">
        <div class="d-sec-head">
            <div>
                <span class="d-pill is-dark">Als het misgaat</span>
                <h2 id="zekerheid-title">En als het toch <span class="g">misgaat?</span></h2>
            </div>
            <p class="d-sec-lead">Soms klopt een kavel niet met de beschrijving. Daarom staan de termijnen vast, en kijkt er aan het eind een mens naar.</p>
        </div>
        <ol class="d-facts-line is-text">
            @foreach ([
                ['flag', 'Stap 1', 'Je meldt binnen '.$melden.' uur', 'Na levering. Vanaf dat moment wordt de uitbetaling aangehouden.'],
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
            <a class="btn btn-primary" href="{{ route('assurance') }}">Lees hoe zekerheid werkt <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            <a class="btn btn-outline-white" href="{{ route('faq') }}">Veelgestelde vragen</a>
        </div>
    </section>

    {{-- Wat het kost. --}}
    <section class="d-sec d-hw-costs" id="kosten" aria-labelledby="kosten-title">
        <div class="d-sec-head">
            <div>
                <span class="d-pill">Wat het kost</span>
                <h2 id="kosten-title">Gratis plaatsen, betalen bij resultaat.</h2>
            </div>
            <p class="d-sec-lead">Het tarief staat vooraf per kavel in de kostenopbouw. Niet verkocht betekent geen kosten.</p>
        </div>
        <div class="d-sure-grid">
            <article class="d-sure-tile is-third">
                <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="tag" :size="22" stroke="2" /></span>
                <h3>Geen opgeld voor kopers</h3>
                <p>Je betaalt je bod, de btw-regeling van de kavel{{ $adminFee > 0 ? ', '.Money::format($adminFee).' administratiekosten per bestelling' : '' }} en het transport als je dat wilt. Alles staat erbij voordat je biedt.</p>
            </article>
            <article class="d-sure-tile is-third">
                <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="upload" :size="22" stroke="2" /></span>
                <h3>Gratis plaatsen</h3>
                <p>Geen abonnement en geen plaatsingskosten. Ivy, Nova en Atlas zitten erbij voor elke verkoper.</p>
            </article>
            <article class="d-sure-tile is-third is-dark">
                <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="banknote" :size="22" stroke="2" /></span>
                <h3>Succesfee bij verkoop</h3>
                <p>Verkopende bedrijven betalen alleen over een geslaagde verkoop. Haalt een kavel de reserveprijs niet, dan betaal je niets.</p>
            </article>
        </div>
        <div class="d-sure-actions">
            <a class="btn btn-primary" href="{{ route('pricing') }}">Bekijk de prijzen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            <a class="btn btn-ghost" href="{{ route('business') }}">Zakelijk verkopen</a>
        </div>
    </section>

    <x-marketing.cta text="Of je nu iets zoekt of iets kwijt wilt: begin met één foto of één zin."
        primary="Bekijk de veilingen" :primary-url="route('lots.index')"
        secondary="Kavel plaatsen" :secondary-url="route('sell')" />
</x-layouts.public>
