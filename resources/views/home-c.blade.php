@use('App\Support\Money\Money')
@use('App\Support\PlatformFacts')

@php
    // Termijnen en drempels komen uit dezelfde bron als de code die ze afdwingt.
    $facts = PlatformFacts::all();
    $betalen = (int) $facts['payment_deadline_hours'];
    $melden = (int) $facts['dispute_window_hours'];
    $reageren = (int) $facts['seller_response_hours'];
    $adminFee = (int) $facts['admin_fee_cents'];
    $borg = Money::format((int) config('aucvy.deposit.threshold_cents'));
    $slotVenster = (int) config('aucvy.auction.anti_snipe_window_seconds');
    $verlenging = (int) config('aucvy.auction.anti_snipe_extend_seconds');

    // De route in vijf stappen: titel, uitleg, wie het doet, de gezichten erbij en de clip uit het heftruckverhaal.
    $steps = [
        ['Upload', 'Een paar foto\'s vanaf je telefoon zijn genoeg. Documenten kunnen later.', 'Jij maakt de foto\'s', [], 'verkoop-1'],
        ['Ivy herkent, Nova schrijft', 'Merk, model en conditie met een zekerheidsscore, plus een advertentie die klaarstaat.', 'Ivy en Nova', ['ivy', 'nova'], 'verkoop-2'],
        ['Atlas onderbouwt de waarde', 'Een range op basis van vergelijkbare verkopen, met de bron erbij.', 'Atlas', ['atlas'], 'verkoop-4'],
        ['Jij kiest en keurt goed', 'Veiling, afslag of koop direct. Zonder jouw akkoord gaat niets live.', 'Jij beslist, Finn adviseert', ['finn'], null],
        ['Verkocht en uitbetaald', 'Betaling en uitbetaling lopen via het platform. Transport regel je met de koper.', 'Flow', ['flow'], 'verkoop-6'],
    ];
    // De zes specialisten rond het brein, Ivy eerst: naam, vakgebied, wat ze doen en een voorbeeld van hun werk.
    // De voorbeelden horen bij de heftruck uit "Hoe het werkt" en staan er als voorbeeld bij.
    $team = [
        ['ivy', 'Ivy', 'Coördinator', 'Herkent wat je verkoopt, verdeelt het werk en meldt alleen wat je moet weten.', 'Advertentie geschreven, waarde onderbouwd. Het wacht op jouw akkoord.'],
        ['atlas', 'Atlas', 'Waarde', 'Waarde-indicaties en marktdata.', '€ 9.500 tot € 12.000, op basis van 14 vergelijkbare verkopen.'],
        ['nova', 'Nova', 'Advertentie', 'Advertentietekst en promotie.', 'Titel, omschrijving en specificaties staan klaar voor jouw akkoord.'],
        ['finn', 'Finn', 'Prijs', 'Prijsadvies en verkoopvorm.', 'Afslag past als je een vaste einddatum hebt.'],
        ['flow', 'Flow', 'Transport', 'Transport en planning.', 'De transportindicatie staat bij de kavel; ophalen stem je af met de koper.'],
        ['lex', 'Lex', 'Documenten', 'Documenten en voorwaarden.', 'Onderhoudshistorie en keuringsrapport toegevoegd aan de kavel.'],
    ];
    $checks = [
        ['Geverifieerde verkopers', 'KVK-controle en identiteitscheck voordat een kavel live kan.'],
        ['Kosten vooraf zichtbaar', 'Bod, transport en btw-regeling staan bij elkaar vóórdat je biedt.'],
        ['Houdtermijn op uitbetaling', 'De verkoper ontvangt het geld nadat de koper heeft kunnen controleren.'],
        ['Geschilroute met bemiddeling', 'Niet zoals beschreven? Dan bemiddelt Aucvy tussen koper en verkoper.'],
        ['Biedhistorie vastgelegd', 'Elk bod krijgt een volgnummer en blijft controleerbaar bewaard.'],
        ['Reviews en de Trust Index', 'Koper en verkoper beoordelen elkaar. Samen met levering en documenten bouwt dat de Trust Index op.'],
    ];
    $buyerPoints = [
        ['trending-up', 'Waarde-indicatie bij elke kavel', 'Een range van Atlas, met de bron erbij. Geen belofte, wel houvast.'],
        ['flame', 'Zien wat hot is', 'Je ziet hoeveel mensen een kavel bekeken, opgeslagen en gedeeld hebben, en welke nu het meest leeft.'],
        ['tag', 'Geen opgeld, geen verrassingen', 'Bod, btw en transport staan bij elkaar vóórdat je biedt.'],
    ];
    $questions = [
        'Kopen' => [
            ['Wat kost kopen op Aucvy?', 'Geen opgeld. Je betaalt je bod, de eventuele btw'.($adminFee > 0 ? ', '.Money::format($adminFee).' administratiekosten per bestelling' : '').' en transport als je dat afneemt. Je ziet de kostenopbouw vóórdat je biedt.'],
            ['Is een bod bindend?', 'Ja. Boven '.$borg.' vragen we eerst een borgreservering; win je niet, dan komt die automatisch vrij. Een bod in de laatste '.$slotVenster.' seconden verlengt de veiling met '.$verlenging.' seconden.'],
            ['Wat als een kavel niet klopt?', 'Je betaalt binnen '.$betalen.' uur na de hamerslag. Na levering heb je '.$melden.' uur om iets te melden. De verkoper reageert binnen '.$reageren.' uur, en daarna beoordeelt een medewerker van Aucvy.'],
        ],
        'Verkopen' => [
            ['Wat kost verkopen?', 'Plaatsen is gratis. Je betaalt alleen een succesfee over een geslaagde verkoop. Het tarief zie je vooraf per kavel.'],
            ['Wie mag verkopen?', 'Alleen bedrijven met een geverifieerd zakelijk account. Een concept maken kan al zonder account.'],
            ['Wanneer krijg ik mijn geld?', 'De koper betaalt aan het platform. Na levering heeft de koper '.$melden.' uur om iets te melden. Geen melding? Dan komt de uitbetaling vrij, minus de succesfee.'],
        ],
    ];
@endphp

{{--
    De home (variant C, de standaard) volgens het ontwerp van november: de
    kop met de vraag aan Ivy, een wit vel met de categorieën en de handel van
    dit moment, de route in vijf stappen, het team, de
    vergelijking, de afspraken in getallen, zekerheid, de koperskant en de
    vragen. Aantallen, termijnen en drempels komen uit de code; de bedragen
    in de probeerblokken zijn voorbeelden en staan er zo bij.
--}}
@push('head')
    <x-seo.site-schema />
@endpush

<x-layouts.public over-hero theme="c"
    meta-title="Aucvy: zakelijke veilingen voor bedrijfsgoederen"
    description="Koop en verkoop bedrijfsgoederen op Aucvy, het zakelijke veilingplatform met AI. Upload een paar foto's; Ivy schrijft de advertentie en schat de waarde.">

    {{-- De kop. --}}
    <section class="page-hero d-home-hero" id="top" aria-labelledby="hero-title">
        <canvas class="dots" x-data="dotField" aria-hidden="true"></canvas>
        <div class="wrap">
            <div class="d-home-hero-text">
                {{-- De h1 zegt wat het platform is, in de woorden waarop mensen zoeken; erboven staat wie je daarbij helpt. --}}
                <p class="d-home-kicker">Ondersteund door Ivy. De AI-assistent van Aucvy</p>
                <h1 id="hero-title">Zakelijke veilingen voor <span class="g">bedrijfsgoederen.</span></h1>
                <p class="lead">Het online veilingplatform waar bedrijven machines, inventaris en voertuigen kopen en verkopen. Verkopen begint met één foto, kopen zonder opgeld.</p>
                {{-- De vraag opent het paneel van Ivy; zonder JavaScript wordt het een zoekopdracht. --}}
                <form class="ask" action="{{ route('lots.index') }}" method="get" role="search" onsubmit="if (window.Alpine) { window.dispatchEvent(new CustomEvent('ivy-open', { detail: { text: this.q.value } })); return false; }">
                    <label>
                        <img src="{{ asset('images/agents/ivy.jpg') }}" alt="">
                        <span class="sr">Wat zoek je?</span>
                        <input id="q" name="q" type="text" placeholder="Wat zoek je? Bijvoorbeeld: een koelcel in Utrecht" autocomplete="off">
                    </label>
                    <button class="btn btn-primary" type="submit">Vraag Ivy</button>
                </form>
                {{-- Het bewijs: wat er nu echt op het platform gebeurt. Een cijfer dat nog te klein is, blijft weg (PlatformProof). --}}
                @if (count($proof ?? []) >= 2)
                    <dl class="d-home-proof">
                        @foreach ($proof as $stat)
                            <div><dt>{{ $stat['label'] }}</dt><dd>{{ $stat['value'] }}@if (str_contains($stat['label'], 'beoordelingen'))<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9L12 2.6z"/></svg>@endif</dd></div>
                        @endforeach
                    </dl>
                @endif
                <div class="d-hero-trust">
                    @foreach (['Gratis plaatsen', 'Geen opgeld voor kopers', 'Betalen bij resultaat', 'Geverifieerde verkopers'] as $point)
                        <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>{{ $point }}</b></span>
                    @endforeach
                </div>
            </div>
            @php
                // Rechts de handel van dit moment: een echte kavel uit de uitgelichte rij, liefst een veiling die nog loopt.
                $heroEuro = fn (int $cents): string => '€ '.number_format(intdiv($cents, 100), 0, ',', '.');
                $heroLots = $featured->filter(fn ($lot): bool => $lot->media->isNotEmpty() && $lot->auction !== null && ! $lot->auction->isClosed() && $lot->auction->ends_at?->isFuture());
                // Bij voorkeur de veiling waar het meest op geboden is: die laat het platform het best zien.
                $heroLot = $heroLots->where('sale_type', \App\Enums\SaleType::Auction)->sortByDesc(fn ($lot): int => (int) $lot->auction->bid_count)->first() ?? $heroLots->first();
                $heroBid = $latestBid ?? null;
            @endphp
            @if ($heroLot)
                <div class="d-floats d-home-floats" aria-hidden="true">
                    <div class="d-fc p1">
                        <div class="d-fc-photo">
                            <img class="d-fc-img" src="{{ $heroLot->media->first()->path }}" alt="">
                            <span class="d-fc-pill is-live">Sluit {{ $heroLot->auction->ends_at->diffForHumans() }}</span>
                        </div>
                        <span class="d-fc-t is-clamp">{{ $heroLot->title }}</span>
                        <div class="d-fc-sb" style="margin-top:8px;align-items:flex-end">
                            <div><span class="d-fc-k">{{ $heroLot->sale_type === \App\Enums\SaleType::Auction ? 'Huidig bod' : 'Prijs nu' }}</span><span class="d-fc-v" style="font-size:24px">{{ $heroEuro($heroLot->currentPriceCents()) }}</span></div>
                            @if ($heroLot->sale_type === \App\Enums\SaleType::Auction && $heroLot->auction->bid_count > 0)
                                <span class="d-fc-k">{{ $heroLot->auction->bid_count }} {{ $heroLot->auction->bid_count === 1 ? 'bod' : 'biedingen' }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="d-fc p2 is-dark">
                        @if ($heroLot->mayShowValueComparison())
                            <div class="d-fc-row">
                                <img class="d-fc-face" src="{{ asset('images/agents/atlas.jpg') }}" alt="">
                                <div><span class="d-fc-k">Atlas waardeert</span><span class="d-fc-t">{{ $heroEuro((int) $heroLot->value_min_cents) }} tot {{ $heroEuro((int) $heroLot->value_max_cents) }}</span></div>
                            </div>
                            <div class="d-fc-bar" style="--w:{{ max(8, min(100, (int) round(100 * ($heroLot->currentPriceCents() - $heroLot->value_min_cents) / max(1, $heroLot->value_max_cents - $heroLot->value_min_cents)))) }}%"><i></i></div>
                            <span class="d-fc-k" style="margin-top:8px">Opgeld voor kopers: € 0</span>
                        @else
                            <span class="d-fc-k">Opgeld voor kopers</span>
                            <span class="d-fc-v" style="font-size:40px">€ 0</span>
                            <span class="d-fc-k">Alle kosten staan erbij voordat je biedt.</span>
                        @endif
                    </div>
                    <div class="d-fc p3">
                        <div class="d-fc-row">
                            @if ($heroBid)
                                <span class="d-fc-ic is-ok d-fc-pop"><x-v4.icon name="gavel" :size="18" stroke="2.2" /></span>
                                <div style="min-width:0"><span class="d-fc-k">Nieuw bod, {{ $heroBid->placed_at?->diffForHumans() ?? 'zojuist' }}</span><span class="d-fc-t">{{ $heroEuro((int) $heroBid->amount_cents) }}</span><span class="d-fc-k is-clamp">{{ $heroBid->auction->lot->title }}</span></div>
                            @else
                                <span class="d-fc-ic is-deep d-fc-pop"><x-v4.icon name="shield-check" :size="18" stroke="2.2" /></span>
                                <div><span class="d-fc-t">Geverifieerde verkopers</span><span class="d-fc-k">KVK en identiteit gecontroleerd.</span></div>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <img class="d-home-hero-photo" src="{{ asset('images/v4/footer-gavel.jpg') }}" alt="" width="408" height="685">
            @endif
        </div>
    </section>

    {{-- Het witte vel over de kop: de categorieën als smalle balk en het blok "Nu live". --}}
    <div class="d-home-top">
        <div class="d-home-sheet">
            {{-- De categorieën: één rij ronde tegels, zodat de kavels eronder meteen in beeld staan. --}}
            <section class="d-home-catbar" aria-labelledby="cats-title">
                <div class="d-home-head">
                    <h2 id="cats-title">Waar ben je naar op zoek?</h2>
                    <a class="more" href="{{ route('categories.index') }}">Alle categorieën <x-v4.icon name="arrow-right" :size="14" stroke="2.4" /></a>
                </div>
                <div class="d-home-catrow">
                    @foreach ($categories as $category)
                        @php
                            $photo = 'images/design/cat-'.$category->slug.'.jpg';
                            $total = (int) ($categoryTotals[$category->id] ?? 0);
                        @endphp
                        <a href="{{ route('lots.category', $category) }}">
                            <span class="pic">
                                @if (file_exists(public_path($photo)))
                                    <img src="{{ asset($photo) }}" alt="" loading="lazy" width="168" height="168">
                                @else
                                    <x-v4.icon :name="$category->slug === 'boten-recreatie' ? 'sailboat' : 'box'" :size="30" stroke="1.8" />
                                @endif
                            </span>
                            <strong>{{ $category->name }}</strong>
                            <span class="count">{{ $total }} {{ $total === 1 ? 'kavel' : 'kavels' }}</span>
                        </a>
                    @endforeach
                </div>
            </section>

            {{-- Nu live: per tab een uitgelichte kavel met een lopende klok en vier kavels ernaast (LiveShowcase). --}}
            @php
                $liveTabs ??= [];
                $latestBids ??= collect();
                $firstTab = array_key_first($liveTabs);
                $bidEuro = fn (int $cents): string => '€ '.number_format(intdiv($cents, 100), 0, ',', '.');
            @endphp
            <section class="d-home-live" id="live" aria-labelledby="live-title" x-data="{ tab: @js($firstTab) }">
                <div class="d-home-head">
                    <div>
                        <span class="d-home-label"><i aria-hidden="true"></i>Nu live</span>
                        <h2 id="live-title">De handel van dit moment</h2>
                    </div>
                    @if (count($liveTabs) > 1)
                        <div class="d-live-tabs" role="tablist" aria-label="Kies een selectie">
                            @foreach ($liveTabs as $key => $lots)
                                <button type="button" role="tab" id="live-tab-{{ $key }}" aria-controls="live-panel-{{ $key }}"
                                        :class="{ 'is-on': tab === '{{ $key }}' }" :aria-selected="tab === '{{ $key }}'" :tabindex="tab === '{{ $key }}' ? 0 : -1"
                                        @class(['is-on' => $key === $firstTab]) @click="tab = '{{ $key }}'">{{ \App\Lots\LiveShowcase::TABS[$key] }}</button>
                            @endforeach
                        </div>
                    @endif
                </div>

                @forelse ($liveTabs as $key => $lots)
                    <div class="d-live-grid" role="tabpanel" id="live-panel-{{ $key }}" aria-labelledby="live-tab-{{ $key }}"
                         x-show="tab === '{{ $key }}'" @if ($key !== $firstTab) x-cloak @endif>
                        <x-marketing.live-lot :lot="$lots->first()" spot />
                        @if ($lots->count() > 1)
                            <div class="d-live-rows">
                                @foreach ($lots->skip(1) as $lot)
                                    <x-marketing.live-lot :lot="$lot" />
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="d-home-none">Er loopt op dit moment niets. Zodra er een veiling start, staat hij hier.</p>
                @endforelse

                <div class="d-live-foot">
                    {{-- De laatste biedingen lopen door; de tweede rij is dezelfde lijst, alleen om de lus naadloos te maken. --}}
                    @if ($latestBids->count() >= 4)
                        <div class="d-live-ticker">
                            <span class="lbl"><i aria-hidden="true"></i>Laatste biedingen</span>
                            <div class="track">
                                @foreach ([false, true] as $copy)
                                    <ul @if ($copy) aria-hidden="true" @endif>
                                        @foreach ($latestBids as $bid)
                                            <li><b>{{ $bidEuro((int) $bid->amount_cents) }}</b> op {{ \Illuminate\Support\Str::limit($bid->auction->lot->title, 38) }} <span>{{ $bid->placed_at?->diffForHumans(['short' => true]) }}</span></li>
                                        @endforeach
                                    </ul>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <a class="btn btn-ghost" href="{{ route('lots.index') }}">Alle veilingen bekijken <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
                </div>
            </section>
        </div>
    </div>

    <div class="wrap page-body d-home-body">

        {{-- Zo gaat het: de route in vijf stappen. De stappen lopen vanzelf door (homeRoute); rechts de clip die bij de stap hoort. --}}
        <section class="d-home-route d-bleed" id="reis" aria-labelledby="reis-title"
                 x-data="homeRoute({{ count($steps) }})" :class="{ 'is-running': auto && seen }">
            <div class="d-home-route-head">
                <div>
                    <span class="d-pill is-dark">Zo gaat het</span>
                    <h2 id="reis-title">Jij een foto. <span class="g">Ivy de rest.</span></h2>
                </div>
                <p>Van foto tot uitbetaling in vijf stappen. Kijk mee of klik een stap aan. Zonder jouw akkoord gaat er niets live.</p>
            </div>

            <div class="d-home-route-grid">
                <div class="d-home-route-side">
                    <ol class="d-home-route-steps">
                        @foreach ($steps as $index => [$title, $text, $who])
                            <li @class(['is-on' => $index === 0]) :class="{ 'is-on': step === {{ $index }}, 'is-done': step > {{ $index }} }">
                                <button type="button" @click="go({{ $index }})" :aria-expanded="step === {{ $index }}" aria-controls="reis-scene-{{ $index }}">
                                    <b aria-hidden="true">{{ sprintf('%02d', $index + 1) }}</b>
                                    <span class="t"><strong>{{ $title }}</strong><span>{{ $who }}</span></span>
                                </button>
                                <div class="more"><div><p>{{ $text }}</p></div></div>
                                <span class="bar" aria-hidden="true"><i @animationend="next()"></i></span>
                            </li>
                        @endforeach
                    </ol>
                    <div class="d-cta-actions">
                        <a class="btn btn-primary" href="{{ route('sell') }}">Kavel plaatsen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
                        <a class="btn btn-outline-white" href="{{ route('selling.guide') }}">Bekijk de verkooproute</a>
                    </div>
                </div>

                <div class="d-home-route-stage">
                    @foreach ($steps as $index => [$title, $text, $who, $faces, $clip])
                        <div class="scene" id="reis-scene-{{ $index }}" x-show="step === {{ $index }}" @if ($index !== 0) x-cloak @endif>
                            @if ($clip)
                                <video data-step="{{ $index }}" loop muted playsinline preload="{{ $index === 0 ? 'metadata' : 'none' }}" poster="{{ asset('videos/verhaal/'.$clip.'.jpg') }}" aria-label="{{ $title }}">
                                    <source src="{{ asset('videos/verhaal/'.$clip.'.mp4') }}" type="video/mp4">
                                </video>
                            @else
                                {{-- Geen clip bij de keuze: de drie verkoopvormen, met de keuze uit het voorbeeld. --}}
                                <div class="d-hw-forms">
                                    <div><span class="ic" aria-hidden="true"><x-v4.icon name="gavel" :size="18" stroke="2.2" /></span><strong>Veiling</strong><span class="t">De markt bepaalt de prijs.</span></div>
                                    <div class="is-on"><span class="ic" aria-hidden="true"><x-v4.icon name="arrow-down-right" :size="18" stroke="2.2" /></span><strong>Afslag</strong><span class="t">De prijs daalt tot iemand afmijnt.</span><em>Gekozen</em></div>
                                    <div><span class="ic" aria-hidden="true"><x-v4.icon name="shopping-bag" :size="18" stroke="2.2" /></span><strong>Koop direct</strong><span class="t">Een vaste prijs, meteen verkocht.</span></div>
                                </div>
                            @endif
                            <div class="cap">
                                <span class="who">
                                    <span class="faces" aria-hidden="true">
                                        @forelse ($faces as $face)
                                            <img src="{{ asset('images/agents/'.$face.'.jpg') }}" alt="" width="28" height="28">
                                        @empty
                                            <i><x-v4.icon name="camera" :size="14" stroke="2.2" /></i>
                                        @endforelse
                                    </span>
                                    <span><b>Stap {{ $index + 1 }} van {{ count($steps) }}</b> · {{ $who }}</span>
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

        {{-- Je team: Aucvy is het brein in het midden, de zes specialisten staan eromheen en voeden het (homeBrain). --}}
        <section class="d-sec d-band-grey d-bleed d-home-team" id="zakelijk" aria-labelledby="zakelijk-title"
                 x-data="homeBrain({{ count($team) }})">
            <div class="d-brain-text">
                <span class="d-pill">Je team</span>
                <h2 id="zakelijk-title">Een verkoopteam dat nooit slaapt.</h2>
                <p class="d-sec-lead">Zes specialisten werken samen in één brein: Aucvy. Ivy coördineert, de anderen leveren aan en jij houdt de regie.</p>
            </div>

            <div class="d-brain" @mouseenter="hover = true" @mouseleave="hover = false">
                <div class="d-brain-stage">
                <span class="d-brain-ring" aria-hidden="true"></span>
                @foreach ($team as $index => [$slug, $name, $tag])
                    @php
                        // Zes plekken op de cirkel, Ivy bovenaan; de straal is 38% van het vlak.
                        $angle = -90 + $index * (360 / count($team));
                        $left = round(50 + 38 * cos(deg2rad($angle)), 2);
                        $top = round(50 + 38 * sin(deg2rad($angle)), 2);
                    @endphp
                    {{-- De lijn naar het midden, met een lichtpuntje dat naar het brein loopt. --}}
                    <span class="d-brain-spoke" :class="{ 'is-on': active === {{ $index }} }" style="--a:{{ $angle }}deg;--d:{{ round($index * -0.55, 2) }}s" aria-hidden="true"><i></i></span>
                    <button type="button" class="d-brain-face" :class="{ 'is-on': active === {{ $index }} }" @class(['is-on' => $index === 0])
                            style="left:{{ $left }}%;top:{{ $top }}%" @click="pick({{ $index }})" :aria-pressed="active === {{ $index }}"
                            aria-label="{{ $name }}: {{ $tag }}">
                        <img src="{{ asset('images/agents/'.$slug.'.jpg') }}" alt="" loading="lazy" width="96" height="96">
                        <span>{{ $name }}</span>
                    </button>
                @endforeach
                <div class="d-brain-core">
                    <span class="d-brain-pulse" aria-hidden="true"></span>
                    <span class="d-brain-pulse" aria-hidden="true"></span>
                    <svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="M8.8 40.8 L24 10 L39.2 40.8" stroke="currentColor" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/><circle cx="24" cy="35.6" r="6.9" fill="currentColor"/></svg>
                    <strong>Aucvy</strong>
                </div>
                </div>
            </div>

            <div class="d-brain-below">
                {{-- Wie er nu uitgelicht is: wat hij of zij doet, met een voorbeeld van het werk. --}}
                <div class="d-brain-who" aria-live="polite">
                    @foreach ($team as $index => [$slug, $name, $tag, $role, $example])
                        <div class="d-brain-card" x-show="active === {{ $index }}" @if ($index !== 0) x-cloak @endif>
                            <img src="{{ asset('images/agents/'.$slug.'.jpg') }}" alt="" loading="lazy" width="64" height="64">
                            <div>
                                <span class="d-brain-tag">{{ $tag }}</span>
                                <h3>{{ $name }}</h3>
                                <p>{{ $role }}</p>
                                <p class="d-brain-example"><span>Bijvoorbeeld</span>{{ $example }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-brain-actions">
                    <a class="btn btn-primary" href="{{ route('business') }}">Zakelijk verkopen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
                    <a class="btn btn-ghost" href="{{ route('how-it-works') }}">Hoe het werkt</a>
                </div>
            </div>
        </section>

        {{-- Eerlijk vergeleken: de drie routes als één vergelijking, met de kolom van Aucvy uitgelicht. --}}
        <section class="d-sec" aria-labelledby="compare-title">
            <div class="d-sec-head">
                <div>
                    <span class="d-pill">Eerlijk vergeleken</span>
                    <h2 id="compare-title">Opkoper, zelf adverteren of veilen?</h2>
                </div>
                <p class="d-sec-lead">Elke route heeft zijn moment. Zo zie je per vraag wat je inlevert en wat je ervoor terugkrijgt.</p>
            </div>
            <x-marketing.compare />
            <div class="d-cmp-actions">
                <a class="btn btn-primary" href="{{ route('sell') }}">Kavel plaatsen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
                <a class="btn btn-ghost" href="{{ route('pricing') }}">Bekijk de prijzen</a>
            </div>
        </section>

        {{-- Afspraken in getallen: de termijnen als tijdlijn, van het bod tot een melding. De getallen komen uit de instellingen. --}}
        <section class="d-home-facts d-bleed" aria-labelledby="facts-title">
            <div class="d-sec-head">
                <div>
                    <span class="d-pill is-dark">Afspraken</span>
                    <h2 id="facts-title">Afspraken met <span class="g">een getal erachter.</span></h2>
                </div>
                <p class="d-sec-lead">Van het eerste bod tot een melding achteraf: koper en verkoper weten vooraf wat er wanneer gebeurt.</p>
            </div>
            <ol class="d-facts-line">
                @foreach ([
                    ['tag', 'Bij het bieden', '€ 0', 'opgeld voor de koper, en gratis plaatsen voor jou'],
                    ['banknote', 'Na de hamerslag', $betalen.' u', 'om te betalen na de hamerslag'],
                    ['truck', 'Na levering', $melden.' u', 'meldtermijn voor de koper na levering'],
                    ['message-circle', 'Bij een melding', $reageren.' u', 'voor jouw reactie als er iets gemeld wordt'],
                ] as [$icon, $moment, $number, $text])
                    <li>
                        <span class="d-facts-node" aria-hidden="true"><x-v4.icon :name="$icon" :size="18" stroke="2.2" /></span>
                        <span class="d-facts-when">{{ $moment }}</span>
                        <b>{{ $number }}</b>
                        <p>{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
            <div class="d-facts-actions">
                <a class="btn btn-primary" href="{{ route('assurance') }}">Lees hoe zekerheid werkt <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
                <a class="btn btn-outline-white" href="{{ route('faq') }}">Veelgestelde vragen</a>
            </div>
        </section>

        {{-- Zekerheid: zes dingen die geregeld zijn, als mozaïek met bij elk een stukje bewijs uit het platform zelf. --}}
        @php
            $reviews ??= null;
            $latestBids ??= collect();
            $houdtermijn = (int) config('aucvy.orders.payout_hold_hours');
            $sureEuro = fn (int $cents): string => '€ '.number_format(intdiv($cents, 100), 0, ',', '.');
        @endphp
        <section class="d-sec d-band-grey d-bleed d-home-sure" id="zekerheid" aria-labelledby="zeker-title">
            <div class="d-sec-head">
                <div>
                    <span class="d-pill">Zekerheid</span>
                    <h2 id="zeker-title">Wat er geregeld is.</h2>
                </div>
                <p class="d-sec-lead">Zes dingen die bij elke kavel vaststaan, voor wie koopt en voor wie verkoopt.</p>
            </div>

            <div class="d-sure-grid">
                <article class="d-sure-tile is-dark is-a">
                    <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="badge-check" :size="22" stroke="2" /></span>
                    <h3>{{ $checks[0][0] }}</h3>
                    <p>{{ $checks[0][1] }}</p>
                    <ul class="d-sure-rows">
                        @foreach (['KVK-inschrijving', 'Identiteit', 'Zakelijke rekening'] as $check)
                            <li><span>{{ $check }}</span><b><x-v4.icon name="check" :size="12" stroke="3.2" /> Gecontroleerd</b></li>
                        @endforeach
                    </ul>
                </article>

                <article class="d-sure-tile is-b">
                    <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="file-text" :size="22" stroke="2" /></span>
                    <h3>{{ $checks[1][0] }}</h3>
                    <p>{{ $checks[1][1] }}</p>
                    <ul class="d-sure-rows">
                        <li><span>Btw-regeling</span><b>marge of 21%</b></li>
                        @if ($adminFee > 0)
                            <li><span>Administratiekosten</span><b>{{ Money::format($adminFee) }}</b></li>
                        @endif
                        <li><span>Opgeld</span><b>€ 0</b></li>
                    </ul>
                </article>

                <article class="d-sure-tile is-c">
                    <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="clock" :size="22" stroke="2" /></span>
                    <h3>{{ $checks[2][0] }}</h3>
                    <p>{{ $checks[2][1] }}</p>
                    <p class="d-sure-big"><b>{{ $houdtermijn }} u</b><span>na levering, zonder melding</span></p>
                </article>

                <article class="d-sure-tile is-d">
                    <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="layers" :size="22" stroke="2" /></span>
                    <h3>{{ $checks[4][0] }}</h3>
                    <p>{{ $checks[4][1] }}</p>
                    {{-- De laatste echte biedingen, met hun volgnummer. --}}
                    @if ($latestBids->count() >= 2)
                        <ul class="d-sure-rows">
                            @foreach ($latestBids->take(3) as $bid)
                                <li><span>Bod #{{ $bid->sequence }}</span><b>{{ $sureEuro((int) $bid->amount_cents) }}</b></li>
                            @endforeach
                        </ul>
                    @endif
                </article>

                <article class="d-sure-tile is-e">
                    <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="handshake" :size="22" stroke="2" /></span>
                    <h3>{{ $checks[3][0] }}</h3>
                    <p>{{ $checks[3][1] }}</p>
                    <ol class="d-sure-steps">
                        <li><b>1</b>Melden binnen {{ $melden }} uur na levering</li>
                        <li><b>2</b>De verkoper reageert binnen {{ $reageren }} uur</li>
                        <li><b>3</b>Een medewerker beoordeelt</li>
                    </ol>
                </article>

                <article class="d-sure-tile is-f">
                    <span class="d-sure-ic" aria-hidden="true"><x-v4.icon name="trending-up" :size="22" stroke="2" /></span>
                    <h3>{{ $checks[5][0] }}</h3>
                    <p>{{ $checks[5][1] }}</p>
                    {{-- Het echte gemiddelde, zodra er genoeg gepubliceerde beoordelingen zijn (PlatformProof). --}}
                    @if ($reviews)
                        <p class="d-sure-big"><b>{{ $reviews['score'] }}<svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9L12 2.6z"/></svg></b><span>gemiddeld, uit {{ number_format($reviews['count'], 0, ',', '.') }} beoordelingen</span></p>
                    @endif
                </article>
            </div>

            <div class="d-sure-actions">
                <a class="btn btn-primary" href="{{ route('lots.index') }}">Naar de veilingen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
                <a class="btn btn-ghost" href="{{ route('sell') }}">Kavel plaatsen</a>
            </div>
        </section>

        {{-- Voor kopers: links de foto met een voorbeeldbod, rechts de drie punten waar een koper op let. --}}
        <section class="d-sec d-home-buyers" id="kopen" aria-labelledby="buyers-title">
            <div class="d-buy-example">
                <img src="{{ asset('images/design/vb-designkeuken.jpg') }}" alt="" loading="lazy" width="720" height="408">
                {{-- Een voorbeeldbod, en dat staat er ook bij: het bod ligt onder de range van Atlas. --}}
                <div class="d-buy-bid">
                    <div class="d-buy-bid-top">
                        <span class="d-buy-bid-tag">Voorbeeld</span>
                        <span class="d-buy-bid-count"><x-v4.icon name="users" :size="14" stroke="2.2" /> 9 bieders</span>
                    </div>
                    <span class="d-buy-bid-k">Huidig bod</span>
                    <strong>€ 12.850</strong>
                    <div class="d-buy-bid-atlas">
                        <img src="{{ asset('images/agents/atlas.jpg') }}" alt="" width="28" height="28" loading="lazy">
                        <span>Atlas waardeert <b>€ 15.000 tot € 19.500</b></span>
                    </div>
                    <span class="d-buy-bid-bar" aria-hidden="true"><i class="band"></i><i class="dot"></i></span>
                    <em><x-v4.icon name="arrow-down-right" :size="13" stroke="2.6" /> 14% onder waarde-indicatie</em>
                </div>
            </div>

            <div class="d-buy-text">
                <span class="d-pill">Voor kopers</span>
                <h2 id="buyers-title">Slim bieden. Weten waar je aan toe bent.</h2>
                <ul class="d-buy-points">
                    @foreach ($buyerPoints as [$icon, $title, $text])
                        <li><i aria-hidden="true"><x-v4.icon :name="$icon" :size="18" stroke="2.2" /></i><div><strong>{{ $title }}</strong><span>{{ $text }}</span></div></li>
                    @endforeach
                </ul>
                <div class="d-buy-actions">
                    <a class="btn btn-primary" href="{{ route('lots.index') }}">Ontdek de veilingen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
                    <a class="btn btn-ghost" href="{{ route('how-it-works') }}#kopen">Hoe bieden werkt</a>
                </div>
            </div>
        </section>

        {{-- Vragen: links de kop en Ivy voor wat er niet bij staat, rechts de vragen per groep achter een schakelaar. --}}
        @php $faqIvy = \App\Ivy\Chat\IvyFlags::on('ivy.enabled'); @endphp
        <section class="d-sec d-band-grey d-bleed d-home-ask" id="vragen" aria-labelledby="faq-title" x-data="{ group: @js(array_key_first($questions)) }">
            <div class="d-ask-side">
                <span class="d-pill">Vragen</span>
                <h2 id="faq-title">Vragen die we vaak krijgen</h2>
                <p class="d-sec-lead">Kort antwoord op wat kopers en verkopers het vaakst vragen. De termijnen en bedragen komen uit het platform zelf.</p>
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
                <div class="d-live-tabs" role="tablist" aria-label="Kies een onderwerp">
                    @foreach ($questions as $group => $items)
                        <button type="button" role="tab" id="faq-tab-{{ $loop->index }}" aria-controls="faq-panel-{{ $loop->index }}"
                                :class="{ 'is-on': group === '{{ $group }}' }" :aria-selected="group === '{{ $group }}'" :tabindex="group === '{{ $group }}' ? 0 : -1"
                                @class(['is-on' => $loop->first]) @click="group = '{{ $group }}'">{{ $group }}</button>
                    @endforeach
                </div>
                @foreach ($questions as $group => $items)
                    <div class="d-ask-list" role="tabpanel" id="faq-panel-{{ $loop->index }}" aria-labelledby="faq-tab-{{ $loop->index }}"
                         x-show="group === '{{ $group }}'" @if (! $loop->first) x-cloak @endif>
                        @foreach ($items as [$question, $answer])
                            {{-- Eén vraag tegelijk open: details met dezelfde naam sluiten elkaar. --}}
                            <details class="d-faq-item" name="home-faq-{{ $loop->parent->index }}" @if ($loop->first) open @endif>
                                <summary>{{ $question }}<i aria-hidden="true"><x-v4.icon name="plus" :size="13" stroke="3" /></i></summary>
                                <p>{{ $answer }}</p>
                            </details>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </section>

        <x-marketing.cta secondary="Ontdek de veilingen" :secondary-url="route('lots.index')" />
    </div>

    <div class="sticky-cta" role="group" aria-label="Kopen of verkopen">
        <a class="btn btn-ghost" href="#live">Kopen</a>
        <a class="btn btn-primary" href="{{ route('sell') }}">Kavel plaatsen</a>
    </div>

</x-layouts.public>
