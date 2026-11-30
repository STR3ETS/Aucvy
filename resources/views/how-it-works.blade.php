@use('App\Support\Money\Money')
@use('App\Support\PlatformFacts')

@php
    // De termijnen komen uit dezelfde instellingen als de code die ze afdwingt.
    $betalen = (int) config('aucvy.orders.payment_deadline_hours');
    $melden = (int) config('aucvy.orders.dispute_window_hours');
    $reageren = (int) config('aucvy.orders.seller_response_hours');
    $adminFee = (int) PlatformFacts::all()['admin_fee_cents'];

    // Deel 1: het bedrijf dat verkoopt. [clip, icoon, label, titel, tekst, jij doet, Aucvy doet]
    $selling = [
        ['verkoop-1', 'camera', 'Stap 1 · Upload', 'Het begint met een foto', 'Iemand loopt op weg naar de koffie langs de heftruck, pakt zijn telefoon en maakt drie foto\'s. Geen formulier, geen specificatielijst opzoeken. Documenten kunnen later.', 'Een paar foto\'s maken vanaf je telefoon.', 'Bewaart alles als concept.'],
        ['verkoop-2', 'scan-search', 'Stap 2 · Ivy herkent', 'Ivy ziet meteen wat het is', 'Elektrische heftruck, 2,5 ton, 3.800 draaiuren, gebruikt en in goede staat. Ivy is voor 82% zeker en zegt er eerlijk bij wat ze niet zeker weet: het bouwjaar. Je hoeft dus niet alles na te lopen, alleen dat ene punt.', 'Nakijken wat Ivy aanwijst.', 'Herkent type, capaciteit en conditie, met een zekerheidsscore.'],
        ['verkoop-3', 'file-text', 'Stap 3 · Advertentie', 'Nova schrijft het op, ook de minder mooie kant', 'Titel, omschrijving en specificaties staan klaar. Nova noemt de accu en de lader, en vermeldt ook de slijtage op de vorken. Eerlijk verkoopt beter en voorkomt gedoe achteraf. Zonder jouw akkoord gaat er niets live.', 'Lezen, aanpassen en goedkeuren.', 'Schrijft de advertentie en de specificaties.'],
        ['verkoop-4', 'trending-up', 'Stap 4 · Waarde-indicatie', 'Atlas onderbouwt wat hij waard is', 'Niet één mooi getal, maar een range: € 9.500 tot € 12.000, op basis van 14 vergelijkbare verkopen, met zekerheid midden. Een range, geen belofte. De markt bepaalt straks de prijs, maar jij weet nu waar je staat.', 'De bron bekijken en je prijs bepalen.', 'Zoekt vergelijkbare verkopen en toont de bron.'],
        [null, 'layers', 'Stap 5 · Verkoopvorm', 'Jij kiest hoe je verkoopt', 'Veiling als de markt de prijs mag bepalen. Afslag als het snel moet: de prijs daalt in stappen en wie afmijnt, koopt. Koop direct bij een vaste prijs. Dit bedrijf wil de hal leeg en kiest afslag.', 'De vorm kiezen en je bodemprijs instellen.', 'Laat zien wat elke vorm betekent; de keuze blijft bij jou.'],
        ['verkoop-6', 'banknote', 'Stap 6 · Verkocht', 'Afgemijnd, en dan pas betaald krijgen', 'De prijs start op € 10.500 en daalt. Bij € 9.750 slaat iemand toe. De koper betaalt aan het platform en het transport wordt ingepland. Het geld komt vrij na de houdtermijn, als de koper heeft kunnen controleren of alles klopt.', 'De overdracht afstemmen met de koper.', 'Regelt de betaling en de uitbetaling na de houdtermijn.'],
    ];

    // Deel 2: het bedrijf dat koopt.
    $buying = [
        ['koop-1', 'search', 'Stap 1 · Zoeken', 'Gewoon zeggen wat je zoekt', '"Elektrische heftruck van 2 à 3 ton, in de buurt van Nijmegen." Ivy zet die zin om in filters die je zelf kunt corrigeren. Een paar tellen later staat hij op het scherm.', 'Zoeken in je eigen woorden.', 'Maakt er filters van en toont passende kavels.'],
        ['koop-2', 'eye', 'Stap 2 · Bekijken', 'Eerst weten, dan bieden', 'Foto\'s, specificaties en de waarde-indicatie staan bij elkaar. En de volledige kostenopbouw: geen opgeld, wel de btw-regeling'.($adminFee > 0 ? ', '.Money::format($adminFee).' administratiekosten per bestelling' : '').' en het transport als je dat wilt. Het bedrag dat je daar ziet, is het bedrag dat je straks betaalt. Twijfel je? Waar het kan, plan je een kijkmoment.', 'Vergelijken en eventueel komen kijken.', 'Zet alle kosten klaar vóórdat je biedt.'],
        ['koop-3', 'gavel', 'Stap 3 · Afmijnen', 'De prijs daalt, jij beslist', '€ 10.500. € 10.250. € 10.000. Wachten kan een mooiere prijs opleveren, maar iemand anders kan je voor zijn. Bij € 9.750 sleep je de knop opzij. Slepen in plaats van klikken, zodat je nooit per ongeluk koopt. Bij een veiling bied je tot je maximum en biedt het platform automatisch voor je mee.', 'Bewust bevestigen; een bod is bindend.', 'Legt elk bod vast met een volgnummer.'],
        ['koop-4', 'truck', 'Stap 4 · Betalen en ophalen', 'Pas als het klopt, krijgt de verkoper zijn geld', 'Je betaalt binnen '.$betalen.' uur, aan het platform. Daarna regel je transport of haal je zelf op. Na levering heb je '.$melden.' uur om te controleren en iets te melden. Geen melding? Dan komt de uitbetaling vrij. En de heftruck rijdt weer.', 'Betalen, ophalen en controleren.', 'Houdt de uitbetaling vast tijdens de meldtermijn.'],
    ];

    $parts = [
        ['reis', 'Deel 1 · Het bedrijf dat verkoopt', 'Een heftruck die niets meer doet', 'Sinds de nieuwe machine er is, staat hij achter in de hal. Hij werkt nog prima en is geld waard, maar verkopen blijft liggen. Want wie gaat dat allemaal uitzoeken?', $selling],
        ['kopen', 'Deel 2 · Het bedrijf dat koopt', 'Ondertussen zoekt iemand precies deze heftruck', 'Een ander bedrijf heeft er eentje nodig, maar geen nieuwprijs in het budget en geen zin om tien sites af te lopen. Dit is hetzelfde verhaal, van de andere kant.', $buying],
    ];
@endphp

{{--
    Hoe het werkt: het verhaal van één heftruck, eerst van de kant van het
    bedrijf dat verkoopt en dan van het bedrijf dat koopt. Per kant een
    stappenkiezer: links de stappen, rechts een podium met de clip, de uitleg
    en wat jij doet tegenover wat Aucvy doet. De termijnen komen uit de
    instellingen; de heftruck en de bedragen zijn een voorbeeld.
--}}
<x-layouts.public title="Hoe het werkt" eyebrow="Hoe het werkt" heading="Het verhaal van één heftruck"
    meta-title="Hoe werkt Aucvy? Zakelijk kopen en verkopen · Aucvy"
    description="Zo werkt Aucvy: foto's uploaden, Ivy schrijft de advertentie en schat de waarde, kopers bieden, en daarna betalen, ophalen of laten bezorgen."
    intro="Hij staat stil in een hal in Nijmegen. Een ander bedrijf kan hem net goed gebruiken. Zo komen ze op Aucvy bij elkaar.">
    <x-slot:headline>Het verhaal van <span class="g">één heftruck</span></x-slot:headline>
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
        {{-- Zwevende kaarten: de heftruck van foto tot verkoop. Ter illustratie. --}}
        <div class="sd-floats" aria-hidden="true">
            <div class="sd-fc p1">
                <img class="sd-fc-img" src="{{ asset('videos/verhaal/verkoop-1.jpg') }}" alt="">
                <div class="sd-fc-sb"><span class="sd-fc-t">3 foto's geüpload</span><span class="sd-fc-pill">Concept</span></div>
            </div>
            <div class="sd-fc p2 is-dark">
                <div class="sd-fc-row">
                    <img src="{{ asset('images/agents/ivy.jpg') }}" alt="" style="width:34px;height:34px;border-radius:10px;object-fit:cover">
                    <div><span class="sd-fc-k">Ivy herkent</span><span class="sd-fc-t">Elektrische heftruck, 2,5 ton</span></div>
                </div>
                <div class="sd-fc-bar" style="--w:82%"><i></i></div>
                <span class="sd-fc-k" style="margin-top:8px">82% zeker, bouwjaar nog nakijken</span>
            </div>
            <div class="sd-fc p3">
                <div class="sd-fc-row">
                    <span class="sd-fc-ic is-ok sd-pop"><x-v4.icon name="gavel" :size="18" stroke="2.2" /></span>
                    <div><span class="sd-fc-k">Afgemijnd voor</span><span class="sd-fc-v">€ 9.750</span></div>
                </div>
            </div>
        </div>
    </x-slot:actions>

    {{-- Twee kanten: kies je route. --}}
    <section class="d-sec" aria-labelledby="kanten-title">
        <span class="d-pill">Twee kanten</span>
        <h2 id="kanten-title">Eén verhaal, van twee kanten bekeken.</h2>
        <p class="d-sec-lead">Volg de heftruck vanaf de foto in de hal tot hij bij het volgende bedrijf weer rijdt. De heftruck, de plaats en de bedragen zijn een voorbeeld.</p>
        <div class="sd-routes">
            @foreach ([['reis', 'upload', 'Ik wil verkopen', 'Van een foto naar geld op je rekening, zonder zelf alles uit te zoeken.', $selling, false], ['kopen', 'search', 'Ik wil kopen', 'Van een zin in je eigen woorden naar een machine die weer draait.', $buying, true]] as [$anchor, $icon, $title, $text, $steps, $isDark])
                <a @class(['sd-route', 'is-dark' => $isDark]) href="#{{ $anchor }}">
                    <span class="ic" aria-hidden="true"><x-v4.icon :name="$icon" :size="22" stroke="2.2" /></span>
                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                    <ol>
                        @foreach ($steps as [, , $label, $stepTitle])
                            <li><i>{{ $loop->iteration }}</i>{{ $stepTitle }}</li>
                        @endforeach
                    </ol>
                    <span class="go">{{ count($steps) }} stappen bekijken <x-v4.icon name="arrow-down" :size="15" stroke="2.4" /></span>
                </a>
            @endforeach
        </div>
        <x-marketing.actions primary="Kavel plaatsen" :primary-url="route('sell')" secondary="Bekijk de veilingen" :secondary-url="route('lots.index')" />
    </section>

    {{-- Per kant een stappenkiezer; de tweede in een marine vlak. --}}
    @foreach ($parts as [$anchor, $part, $title, $lead, $steps])
        @php $isBuying = $anchor === 'kopen'; @endphp
        <section @class(['d-sec', 'sd-panel' => $isBuying]) id="{{ $anchor }}" aria-labelledby="{{ $anchor }}-title"
                 x-data="{ step: 0, init() { const target = document.getElementById(location.hash.slice(1)); if (target && this.$root.contains(target) && target.closest('.sd-steplist')) { this.step = [...this.$root.querySelectorAll('.sd-steplist > li')].indexOf(target); } }, show(index) { this.step = index; this.$nextTick(() => this.$root.querySelectorAll('video').forEach((video, i) => i === index ? video.play().catch(() => {}) : video.pause())); } }">
            <span @class(['d-pill', 'is-dark' => $isBuying])>{{ $part }}</span>
            <h2 id="{{ $anchor }}-title">{{ $title }}</h2>
            <p class="d-sec-lead">{{ $lead }}</p>

            <div class="sd-stepper">
                <ol class="sd-steplist" role="tablist" aria-label="Stappen">
                    @foreach ($steps as [$clip, $icon, $label, $stepTitle])
                        <li role="presentation"@if ($label === 'Stap 5 · Verkoopvorm') id="vormen"@endif>
                            <button type="button" role="tab" id="{{ $anchor }}-tab-{{ $loop->index }}" aria-controls="{{ $anchor }}-stap-{{ $loop->index }}"
                                    @class(['is-on' => $loop->first]) :class="step === {{ $loop->index }} && 'is-on'"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}" :aria-selected="step === {{ $loop->index }}"
                                    @click="show({{ $loop->index }})">
                                <span class="n" aria-hidden="true"><x-v4.icon :name="$icon" :size="18" stroke="2.2" /></span>
                                <span><small>{{ $label }}</small><strong>{{ $stepTitle }}</strong></span>
                            </button>
                        </li>
                    @endforeach
                </ol>

                <div class="sd-stage">
                    @foreach ($steps as [$clip, $icon, $label, $stepTitle, $text, $you, $we])
                        <article class="sd-stage-panel" role="tabpanel" id="{{ $anchor }}-stap-{{ $loop->index }}" aria-labelledby="{{ $anchor }}-tab-{{ $loop->index }}"
                                 x-show="step === {{ $loop->index }}" @unless ($loop->first) x-cloak @endunless>
                            <div class="sd-stage-media">
                                @if ($clip)
                                    <video muted loop playsinline preload="{{ $loop->first ? 'metadata' : 'none' }}" @if ($loop->first && ! $isBuying) autoplay @endif poster="{{ asset('videos/verhaal/'.$clip.'.jpg') }}" aria-label="{{ $stepTitle }}">
                                        <source src="{{ asset('videos/verhaal/'.$clip.'.mp4') }}" type="video/mp4">
                                    </video>
                                @else
                                    <div class="sd-stage-forms" aria-hidden="true">
                                        <span><x-v4.icon name="gavel" :size="18" stroke="2.2" />Veiling</span>
                                        <span class="is-on"><x-v4.icon name="arrow-down-right" :size="18" stroke="2.2" />Afslag</span>
                                        <span><x-v4.icon name="shopping-bag" :size="18" stroke="2.2" />Koop direct</span>
                                    </div>
                                @endif
                            </div>
                            <div class="sd-stage-body">
                                <span class="sd-stage-label">{{ $label }}</span>
                                <h3>{{ $stepTitle }}</h3>
                                <p>{{ $text }}</p>
                                <div class="sd-pair">
                                    <div><strong><x-v4.icon name="user" :size="14" stroke="2.4" />Jij doet</strong><span>{{ $you }}</span></div>
                                    <div><strong><x-v4.icon name="sparkles" :size="14" stroke="2.4" />Aucvy doet</strong><span>{{ $we }}</span></div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            @if ($isBuying)
                <x-marketing.actions primary="Bekijk de veilingen" :primary-url="route('lots.index')" secondary="Alle categorieën" :secondary-url="route('categories.index')" dark />
            @else
                <p class="d-hint" style="margin-top:28px">Verkopen op Aucvy is alleen voor bedrijven. Een concept maken kan zonder account; om te publiceren heb je een geverifieerd zakelijk account nodig.</p>
                <x-marketing.actions primary="Kavel plaatsen" :primary-url="route('sell')" secondary="Zakelijk verkopen" :secondary-url="route('business')" />
            @endif
        </section>
    @endforeach

    {{-- Als het misgaat: vier stappen met een termijn. --}}
    <section class="d-sec" id="zekerheid" aria-labelledby="zekerheid-title">
        <span class="d-pill">Zekerheid</span>
        <h2 id="zekerheid-title">En als het toch misgaat?</h2>
        <p class="d-sec-lead">Soms klopt een kavel niet met de beschrijving. Daarom staan de termijnen vast, en kijkt er aan het eind een mens naar.</p>
        <ol class="sd-timeline">
            <li><b>1</b><strong>Je meldt binnen {{ $melden }} uur</strong><span>Na levering. Vanaf dat moment wordt de uitbetaling aangehouden.</span></li>
            <li><b>2</b><strong>Verkoper reageert binnen {{ $reageren }} uur</strong><span>Met eigen bewijs.</span></li>
            <li><b>3</b><strong>Een medewerker beoordeelt</strong><span>Geen algoritme.</span></li>
            <li><b>4</b><strong>Uitkomst met motivering</strong><span>Alsnog leveren, een prijscorrectie of terugdraaien.</span></li>
        </ol>
        {{-- Eerlijk over wat er nog niet is - geen escrow-claim (hfst. 9/18). --}}
        <p class="d-soft is-warn" style="margin:20px 0 0;padding:14px 18px;font-weight:500;color:#5c3a0c"><strong style="color:#8f5209">Waar we nog aan werken.</strong> Derdengelden-afwikkeling, technische keuring en verzekerd transport. Dat staat hier pas als het er echt is, niet eerder.</p>
        <x-marketing.actions primary="Lees hoe zekerheid werkt" :primary-url="route('assurance')" secondary="Veelgestelde vragen" :secondary-url="route('faq')" />
    </section>

    {{-- Wat het kost. --}}
    <section class="d-sec d-band-grey" id="kosten" aria-labelledby="kosten-title">
        <span class="d-pill">Wat het kost</span>
        <h2 id="kosten-title">Gratis plaatsen, betalen bij resultaat.</h2>
        <p class="d-sec-lead">Kopers betalen geen opgeld. Verkopende bedrijven betalen alleen een succesfee over een geslaagde verkoop, en het tarief staat vooraf per kavel in de kostenopbouw. Niet verkocht betekent geen kosten.</p>
        <div class="sd-costs">
            <div><b>€ 0</b><span>om te plaatsen, met Ivy, Nova en Atlas inbegrepen</span></div>
            <div><b>€ 0</b><span>opgeld voor de koper: je betaalt wat je biedt</span></div>
            <div><b>Fee</b><span>alleen bij een geslaagde verkoop, vooraf per kavel zichtbaar</span></div>
        </div>
        <x-marketing.actions primary="Bekijk de prijzen" :primary-url="route('pricing')" secondary="Zakelijk verkopen" :secondary-url="route('business')" />
    </section>

    <x-marketing.cta text="Of je nu iets zoekt of iets kwijt wilt: begin met één foto of één zin."
        primary="Bekijk de veilingen" :primary-url="route('lots.index')"
        secondary="Kavel plaatsen" :secondary-url="route('sell')" />
</x-layouts.public>
