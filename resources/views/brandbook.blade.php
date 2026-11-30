@php
    $arrow = '<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>';
    $mark = '<svg aria-hidden="true" viewBox="0 0 48 48" fill="none"><path d="M8.8 40.8 L24 10 L39.2 40.8" stroke="currentColor" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"></path><circle cx="24" cy="35.6" r="6.9" fill="currentColor"></circle></svg>';
    $check = '<svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7"></path></svg>';

    $sections = [
        'logo' => 'Logo',
        'kleur' => 'Kleur',
        'typografie' => 'Typografie',
        'knoppen' => 'Knoppen',
        'labels' => 'Labels en chips',
        'kaarten' => 'Kaarten',
        'vlakken' => 'Vlakken',
        'iconen' => 'Iconen',
        'maten' => 'Ruimte, hoeken, schaduw',
        'beweging' => 'Beweging',
        'beeld' => 'Beeld',
        'toon' => 'Toon',
        'toegankelijk' => 'Toegankelijkheid',
        'dashboard' => 'Naar het dashboard',
    ];

    $colors = [
        'Kern' => [
            ['Marine', '#132a7c', '--deep', 'De grote vlakken: kopband, stappenblok, afsluiter en voettekst, met stippen en een lichte gloed.'],
            ['Aucvy-blauw', '#2f6bff', '--blue', 'Knoppen voor bieden, kopen en zoeken, accenten, de stip in labels, de actieve chip.'],
            ['Diepblauw', '#1f4fe0', '--blue-2', 'Ingedrukt en hover op blauw.'],
            ['Navyblauw', '#1f419b', '--lav op licht', 'Links, rollabels en accenttekst op een lichte ondergrond.'],
            ['Inkt', '#0e1526', '--ink', 'Tekst op licht en de hoofdknop op licht.'],
            ['Nacht', '#0a0c13', '--bg', 'Donkere ondergrond: de nachtversie van de pagina.'],
            ['Lavendel', '#9db9ff', '--lav', 'Accent op donker en de focusring.'],
        ],
        'Ondergrond en tekst' => [
            ['Pagina', '#f4f5f9', 'body', 'De lichte ondergrond van de hele site.'],
            ['Wit', '#ffffff', '', 'Kaarten, panelen, velden.'],
            ['Zacht vlak', '#eef1f9', '', 'Nummerlabels, grijze knoppen bij hover.'],
            ['Lichtblauw vlak', '#eaf0ff', '', 'Open vraag, rollabel, actieve keuze.'],
            ['Tekst gedimd', '#4b556e', '--dim op licht', 'Lopende tekst onder koppen, uitleg.'],
            ['Tekst op blauw', '#e3eaff', '', 'Leadtekst in de blauwe kopband.'],
        ],
        'Status' => [
            ['Groen', '#17a36b', '', 'Vinkjes, "Opgeld € 0", bevestigd.'],
            ['Groen tekst', '#0b6b44', '--green op licht', 'Positieve tekst op een licht groen vlak (#e4f6ec).'],
            ['Mint', '#3ddc97', '--green', 'Positief op donker.'],
            ['Rood', '#e5484d', '', 'Doorgestreept opgeld, fouten.'],
            ['Ster', '#ffc24a', '', 'Alleen voor sterren in reviews.'],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<x-head.meta title="Brandbook · Aucvy" description="De bouwstenen van Aucvy: logo, kleur, typografie, knoppen, kaarten, beweging en toon, zoals op de home." :canonical="route('brandbook')" noindex />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<x-head.icons />
<script>document.documentElement.classList.add('js')</script>
@vite(['resources/css/home-d.css', 'resources/css/brandbook.css'])
</head>
<body>

{{--
    Het brandbook: de bouwstenen van de home (ontwerp D, aucvy-homepage.zip),
    gedocumenteerd met de echte klassen uit home-d.css. Bedoeld om het
    dashboard en de andere pagina's op af te stemmen; het laatste hoofdstuk
    zet het ontwerp naast wat het dashboard nu doet.
--}}
<header class="top solid" id="topbar">
<div class="wrap">
<a class="brand" href="{{ route('home') }}"><svg class="mk" aria-hidden="true" width="30" height="30" viewBox="0 0 48 48" fill="none"><g class="gv"><path class="l1" d="M8.8 40.8 L24 10" stroke="currentColor" stroke-width="10" stroke-linecap="round"></path><path class="l2" d="M24 10 L39.2 40.8" stroke="currentColor" stroke-width="10" stroke-linecap="round"></path></g><circle class="dt" cx="24" cy="35.6" r="6.9" fill="currentColor"></circle></svg><span>Aucvy</span></a>
<nav class="nav" aria-label="Brandbook"><a href="#logo">Logo</a><a href="#kleur">Kleur</a><a href="#typografie">Type</a><a href="#kaarten">Kaarten</a><a href="#dashboard">Dashboard</a></nav>
<div class="top-cta"><a class="btn btn-white btn-sm" href="{{ route('home') }}">Naar de home</a></div>
</div>
</header>

<main class="lt">

<div class="heroband" style="margin-top:-76px;padding-top:76px;background:#132a7c">
<div class="dotwrap" aria-hidden="true"><div class="dots" style="bottom:0"></div><div class="dots glow" style="bottom:0"></div></div>
<section class="hero" style="padding:72px 0 88px">
<div class="wrap">
<div class="center">
<span class="tag">Brandbook · versie 30 november 2026</span>
<h1 style="color:#fff;max-width:900px">Zo ziet Aucvy eruit.</h1>
<p class="sub" style="color:#e3eaff">De bouwstenen van de nieuwe home, met de echte kleuren, maten en klassen. Gebruik ze om het dashboard en de andere pagina's recht te trekken.</p>
</div>
</div>
</section>
</div>

<div class="bb">
<nav class="bb-toc" aria-label="Hoofdstukken">
<p>Hoofdstukken</p>
@foreach ($sections as $id => $label)
<a href="#{{ $id }}">{{ $label }}</a>
@endforeach
</nav>

<div class="bb-main">

{{-- Logo --}}
<section class="bb-sec" id="logo">
<header><span class="tag">01 · Logo</span><h2>Het teken en het woord</h2><p>Een A van twee dikke, ronde lijnen met een stip eronder: de hamer die valt. Naast het teken staat "Aucvy" in Manrope ExtraBold, met een iets strakkere letterafstand.</p></header>
<div class="bb-grid c3">
<div class="bb-stage blue" style="justify-content:center;min-height:200px"><div class="bb-logo white">{!! $mark !!}Aucvy</div></div>
<div class="bb-stage night" style="justify-content:center;min-height:200px"><div class="bb-logo white">{!! $mark !!}Aucvy</div></div>
<div class="bb-stage light" style="justify-content:center;min-height:200px"><div class="bb-logo ink">{!! $mark !!}Aucvy</div></div>
</div>
<div class="bb-grid c2">
<div class="bb-card">
<span class="bb-label">Opbouw</span>
<div class="bb-clear"><div class="bb-logo ink">{!! $mark !!}Aucvy</div></div>
<ul>
<li>Teken: viewBox 48, lijndikte 10, ronde uiteinden; stip met straal 6,9 op (24, 35,6).</li>
<li>Woord: Manrope 800, letterafstand -0,02em. In de kopbalk 22px naast een teken van 30px.</li>
<li>Altijd in één kleur: wit op blauw of donker, inkt (#0e1526) op licht.</li>
</ul>
</div>
<div class="bb-card">
<span class="bb-label">Beweging van het logo</span>
<p>Bij het laden tekent de A zichzelf en valt de stip erin; daarna knikt het teken af en toe, als een hamerslag. Bij aanwijzen slaat hij één keer. Met "minder beweging" aan staat het stil.</p>
<div class="bb-dont"><b>Niet</b>Het teken uitrekken, een verloop of schaduw geven, de stip een andere kleur geven, of het woord in een ander lettertype zetten.</div>
</div>
</div>
</section>

{{-- Kleur --}}
<section class="bb-sec" id="kleur">
<header><span class="tag">02 · Kleur</span><h2>Blauw, inkt en veel licht</h2><p>De pagina is licht (#f4f5f9) met witte kaarten. Marine is voor de grote vlakken, helder blauw voor de handelingen die geld raken. Inkt is de tekst en de hoofdknop. Groen betekent "goed geregeld", rood alleen wat weg is of fout gaat.</p></header>
@foreach ($colors as $group => $swatches)
<span class="bb-label">{{ $group }}</span>
<div class="bb-grid c3">
@foreach ($swatches as [$name, $hex, $token, $use])
<div class="bb-swatch"><i style="background:{{ $hex }}{{ $hex === '#ffffff' ? ';border-bottom:1px solid rgba(14,21,38,.1)' : '' }}"></i><div><b>{{ $name }}</b><span>{{ $hex }}@if ($token) · {{ $token }}@endif</span><small>{{ $use }}</small></div></div>
@endforeach
</div>
@endforeach
<div class="bb-grid c2">
<div class="bb-card"><span class="bb-label">Lijnen</span><p>Op licht: <span class="bb-code">rgba(14,21,38,.1)</span>. Op donker of blauw: <span class="bb-code">rgba(255,255,255,.1)</span> tot <span class="bb-code">.22</span> voor glazen knoppen.</p></div>
<div class="bb-card"><span class="bb-label">Verhouding</span><p>Ongeveer 70% licht (pagina en kaarten), 20% marine (kopband, stappen, afsluiter, voettekst), 10% blauw, inkt en status. Nooit twee marine vlakken direct onder elkaar zonder licht ertussen.</p></div>
</div>
</section>

{{-- Typografie --}}
<section class="bb-sec" id="typografie">
<header><span class="tag">03 · Typografie</span><h2>Manrope, groot en strak</h2><p>Eén lettertype: Manrope, via Google Fonts (400, 500, 600, 700, 800). Koppen zijn groot, medium (500) en strak gespatieerd. Vet is voor getallen, labels en het logo, niet voor koppen.</p></header>
<div class="bb-type">
<div><span class="spec"><b>Display</b>clamp(36px, 5,6vw, 80px) · 500 · -0,05em · regel 1,06</span><span class="sample" style="font-size:clamp(36px,5.6vw,80px);font-weight:500;letter-spacing:-.05em;line-height:1.06">Word zelf veilingmeester.</span></div>
<div><span class="spec"><b>Kop 1</b>clamp(42px, 6,2vw, 84px) · 500 · -0,05em · regel 1</span><span class="sample" style="font-size:clamp(34px,4.6vw,64px);font-weight:500;letter-spacing:-.05em;line-height:1">Weet met wie u handelt.</span></div>
<div><span class="spec"><b>Kop 2</b>clamp(32px, 4vw, 52px) · 500 · -0,05em · regel 1</span><h2 class="sample">Goed om te weten</h2></div>
<div><span class="spec"><b>Kop 3</b>24px · 500 (600 op een lichte kaart) · -0,035em</span><h3 class="sample" style="font-weight:600">Kopers bieden, zonder opgeld.</h3></div>
<div><span class="spec"><b>Paneelkop</b>30px · 600 · -0,04em</span><span class="sample" style="font-size:30px;font-weight:600;letter-spacing:-.04em">Het aanbod van dit moment</span></div>
<div><span class="spec"><b>Lead</b>18px · 400 · gedimd</span><p class="sub sample">U zet uw kavel in 5 minuten online en volgt elk bod.</p></div>
<div><span class="spec"><b>Tekst</b>17px · 400 · regel 1,5 · -0,01em</span><p class="sample">Van één machine tot een complete bedrijfsinventaris. Foto's maken en uploaden, meer hoeft u niet aan te leveren.</p></div>
<div><span class="spec"><b>Bedrag</b>28 tot 32px · 800 · cijfers op gelijke breedte</span><span class="sample" style="font-size:32px;font-weight:800;letter-spacing:-.03em;font-variant-numeric:tabular-nums">€ 12.850</span></div>
<div><span class="spec"><b>Bovenkop</b>11 tot 12px · 700 · hoofdletters · +0,12em</span><span class="sample bb-label" style="color:#0e1526">Dat doet Ivy</span></div>
<div><span class="spec"><b>Klein</b>13 tot 13,5px · 600</span><span class="sample" style="font-size:13.5px;font-weight:600;color:#4b556e">Bedragen exclusief btw. Transport ziet u voordat u biedt.</span></div>
</div>
<div class="bb-grid c2">
<div class="bb-do"><b>Wel</b>Een woord markeren met een wit blok erachter, licht gekanteld, zoals "veilingmeester." in de kop. Eén keer per scherm.</div>
<div class="bb-dont"><b>Niet</b>Koppen in 800, hoofdletters in koppen, of meer dan één markering in beeld.</div>
</div>
</section>

{{-- Knoppen --}}
<section class="bb-sec" id="knoppen">
<header><span class="tag">04 · Knoppen</span><h2>Pillen die meeveren</h2><p>Alle knoppen zijn pillen: 54px hoog (44px klein), 600, 17px. Ze komen 2px omhoog bij aanwijzen, de pijl schuift 5px op, en bij indrukken veren ze even in. Per vlak één hoofdknop.</p></header>
<div class="bb-stage blue"><div class="dots" aria-hidden="true"></div>
<a class="btn btn-white" href="#knoppen">Start uw veiling {!! $arrow !!}</a>
<a class="btn btn-glass" href="#knoppen">Bekijk de veilingen</a>
<a class="btn btn-white btn-sm" href="#knoppen">Klein</a>
</div>
<div class="bb-stage page">
<a class="btn btn-white" href="#knoppen">Start uw veiling {!! $arrow !!}</a>
<a class="btn btn-glass" href="#knoppen">Bekijk de veilingen</a>
<a class="btn btn-blue" href="#knoppen">Bied mee</a>
<a class="btn btn-blue btn-sm" href="#knoppen">Zoek met Ivy</a>
</div>
<div class="bb-grid c3">
<div class="bb-card"><span class="bb-label">Hoofdknop</span><p>Op blauw of donker: wit met inkt (<span class="bb-code">.btn-white</span>). Op licht wordt dezelfde knop inkt met wit, met een lichtstreep die erover glijdt.</p></div>
<div class="bb-card"><span class="bb-label">Tweede knop</span><p>Glas op blauw (wit 14%, rand 22%), wit met een lijn op licht (<span class="bb-code">.btn-glass</span>). Nooit twee hoofdknoppen naast elkaar.</p></div>
<div class="bb-card"><span class="bb-label">Blauw</span><p>Voor wat geld of zoeken raakt: bieden, kopen, zoeken met Ivy (<span class="bb-code">.btn-blue</span>). Zo leert de koper: blauw is handelen.</p></div>
</div>
</section>

{{-- Labels --}}
<section class="bb-sec" id="labels">
<header><span class="tag">05 · Labels en chips</span><h2>Kleine pillen met een stip</h2><p>Een sectie begint met een label: een pil met een stip ervoor. Een nummer (01 / 05) volgt dezelfde vorm. Keuzes zijn chips van 44px hoog.</p></header>
<div class="bb-stage blue"><div class="dots" aria-hidden="true"></div>
<span class="tag" style="background:rgba(255,255,255,.12);color:#fff;border:0">Voor kopers altijd 0% opgeld</span>
<span class="role">Dat doet Ivy</span>
<span class="num" style="background:rgba(255,255,255,.1);color:#fff">01<i style="font-style:normal;opacity:.6">&nbsp;/ 05</i></span>
</div>
<div class="bb-stage page">
<span class="tag">Aanbod</span>
<span class="num">02<i style="font-style:normal;opacity:.6">&nbsp;/ 05</i></span>
<span class="lot"><span class="zero" style="display:inline-flex">Opgeld € 0</span></span>
<span class="ivychips"><button type="button">heftruck</button><button type="button" class="on">koeling</button></span>
<em style="font-style:normal;font-size:12px;font-weight:700;border:1px solid rgba(14,21,38,.16);border-radius:999px;padding:3px 10px">Voorbeeld</em>
</div>
<div class="bb-grid c2">
<div class="bb-card"><span class="bb-label">Het label "Voorbeeld"</span><p>Alles wat niet echt is (een voorbeeldbedrag, een verzonnen review, een voorbeeldnaam) draagt dit kleine omrande label. Zo blijft de pagina eerlijk zonder minder mooi te worden.</p></div>
<div class="bb-card"><span class="bb-label">Opgeld € 0</span><p>Groene tekst met een groen vinkje ervoor. Staat bij elke prijs die een koper ziet.</p></div>
</div>
</section>

{{-- Kaarten --}}
<section class="bb-sec" id="kaarten">
<header><span class="tag">06 · Kaarten</span><h2>Wit, ruim en met een blauwe schaduw</h2><p>Kaarten liggen wit op de lichte pagina, met een fijne lijn en een lange, zachte schaduw die naar blauw trekt. Grote panelen hebben hoeken van 28px, kavel- en categoriekaarten 14px. Ze kantelen licht mee met de muis.</p></header>
<div class="bb-grid c3">
<a class="lot" href="{{ route('lots.index') }}">
<span class="ph"><img src="{{ asset('images/home/machines.jpg') }}" alt="Heftruck in een magazijn"><span class="pilltag live"><i></i>Nu live</span></span>
<span class="bd">
<span class="meta">Heftrucks · Apeldoorn</span>
<b class="t">Elektrische heftruck, 2,5 ton</b>
<span class="pr"><span><small>Vaste prijs</small><strong>€ 7.400</strong></span><span class="zero">Opgeld € 0</span></span>
<span class="atlas"><small>Waarde-indicatie van Atlas</small><span class="bar" style="--p:54%"><i></i></span><span class="ends"><b>€ 6.500</b><b>€ 8.200</b></span></span>
<span class="go">Koop direct {!! $arrow !!}</span>
</span>
</a>
<div style="display:flex;flex-direction:column;gap:18px">
<a class="cat has" href="{{ route('categories.index') }}"><span class="ph"><img src="{{ asset('images/home/horeca.jpg') }}" alt=""></span><span class="ft"><b>Horeca &amp; keuken</b><small>24 kavels</small></span></a>
<div class="bb-card"><span class="bb-label">Kavelkaart</span><p>Foto 4:3 met hoeken, daaronder categorie en plaats in kleine hoofdletters, titel, prijs met "Opgeld € 0", de balk van Atlas en één blauwe knop.</p></div>
</div>
<div class="lightsec" style="display:flex;align-items:flex-start"><article class="cell" style="padding:28px">
<div class="who"><span class="num">02<i>/ 05</i></span><span class="role">Dat doet Ivy</span></div>
<h3>Ivy herkent het en schrijft uw kavel.</h3>
<p>Uw digitale veilingassistent maakt de kavelteksten en geeft een onderbouwde waarde-indicatie.</p>
</article></div>
</div>
<div class="bb-grid c2">
<div class="bb-card"><span class="bb-label">Schaduw van een kaart</span><p><span class="bb-code">0 1px 2px rgba(14,21,38,.04), 0 26px 50px -38px rgba(31,65,155,.4)</span></p><p>Bij aanwijzen kleurt de rand blauw (rgba(47,107,255,.55)).</p></div>
<div class="bb-card"><span class="bb-label">Binnenkaart</span><p>Een kaart in een kaart (het voorbeeld in een stap) is wit met een lijn en een eigen, kortere schaduw: <span class="bb-code">0 18px 40px -26px rgba(14,21,38,.45)</span>, hoeken 20px.</p></div>
</div>
</section>

{{-- Vlakken --}}
<section class="bb-sec" id="vlakken">
<header><span class="tag">07 · Vlakken</span><h2>Marine met stippen</h2><p>De grote vlakken (kopband, "Hoe werkt Aucvy", de afsluiter en de voettekst) zijn marine (#132a7c) en dragen een rustig drijvend stippenraster met een lichtvlek die erdoorheen trekt, en in de kopband de muis volgt.</p></header>
<div class="bb-grid c2">
<div class="bb-stage blue" style="min-height:220px;align-items:flex-end"><div class="dots" aria-hidden="true"></div><div class="dots glow" aria-hidden="true"></div><div><span class="bb-label" style="color:#e3eaff">Marine vlak</span><p style="color:#fff;font-size:20px;font-weight:500">Marine, hoeken 32px, stippen om de 26px, een lichte blauwe gloed.</p></div></div>
<div class="bb-stage night" style="min-height:220px;align-items:flex-end;background:linear-gradient(165deg,#132f8a 0,#0e1638 46%,#0b0e1c 100%)"><div><span class="bb-label" style="color:#b9c0d4">Diep vlak</span><p style="color:#fff;font-size:20px;font-weight:500">Verloop van #132f8a naar #0b0e1c, voor donkere cellen.</p></div></div>
</div>
<div class="bb-card"><span class="bb-label">Stippenraster</span><p><span class="bb-code">radial-gradient(rgba(255,255,255,.2) 1.2px, transparent 1.9px)</span> op 26 × 26px, naar onder weggevaagd met een masker. Op licht: niet gebruiken.</p></div>
</section>

{{-- Iconen --}}
<section class="bb-sec" id="iconen">
<header><span class="tag">08 · Iconen</span><h2>Lijniconen met ronde uiteinden</h2><p>Lijniconen op een raster van 24, lijndikte 2 (2,4 tot 2,6 in knoppen), ronde uiteinden en hoeken. Dezelfde familie als de iconen in het dashboard (Lucide).</p></header>
<div class="bb-stage light" style="gap:28px;color:#0e1526">
@foreach (['camera', 'sparkles', 'gavel', 'banknote', 'shield-check', 'trending-up', 'message-circle', 'share', 'search', 'check', 'clock', 'truck'] as $icon)
<span style="display:flex;flex-direction:column;align-items:center;gap:8px;font-size:12px;font-weight:600;color:#4b556e"><x-v4.icon :name="$icon" :size="28" stroke="2" /><span>{{ $icon }}</span></span>
@endforeach
</div>
<div class="bb-grid c2">
<div class="bb-card"><span class="bb-label">Pijl</span><p>De pijl naar rechts hoort bij een knop die je verder brengt, en schuift mee bij aanwijzen. Nooit als teken in een zin.</p></div>
<div class="bb-card"><span class="bb-label">Vinkje</span><p>Wit vinkje in een groene cirkel (#17a36b) voor wat geregeld is: "Opgeld € 0", "Gegevens gecontroleerd".</p></div>
</div>
</section>

{{-- Maten --}}
<section class="bb-sec" id="maten">
<header><span class="tag">09 · Ruimte, hoeken, schaduw</span><h2>Ruim en rond</h2><p>De inhoud staat in een kolom van maximaal 1240px met 24px rand. Secties hebben 120px ruimte erboven. Hoeken zijn ruim; hoe groter het vlak, hoe ronder.</p></header>
<div class="bb-radius">
<div style="border-radius:999px;width:180px">999 · knoppen, labels</div>
<div style="border-radius:14px">14 · kavel- en categoriekaart</div>
<div style="border-radius:20px">20 · binnenkaart, vraag</div>
<div style="border-radius:24px">24 · stap</div>
<div style="border-radius:28px">28 · paneel, cel</div>
<div style="border-radius:32px">32 · blauw vlak</div>
</div>
<div class="bb-grid c3">
<div class="bb-shadow" style="box-shadow:0 1px 2px rgba(14,21,38,.04),0 26px 50px -38px rgba(31,65,155,.4)">Kaart op licht</div>
<div class="bb-shadow" style="box-shadow:0 18px 40px -26px rgba(14,21,38,.45)">Binnenkaart</div>
<div class="bb-shadow" style="box-shadow:0 60px 120px -40px rgba(0,0,0,.5)">Groot beeld (video)</div>
</div>
<div class="bb-card"><span class="bb-label">Ruimte</span><ul><li>Paneel: 40px binnenruimte, cel 32px, kaart 24px.</li><li>Tussen kaarten 18px, tussen blokken in een paneel 28px.</li><li>Raakvlakken minimaal 44 × 44px.</li></ul></div>
</section>

{{-- Beweging --}}
<section class="bb-sec" id="beweging">
<header><span class="tag">10 · Beweging</span><h2>Rustig en snel</h2><p>Twee curves. Wat je aanraakt reageert meteen en loopt zacht uit, wat binnenkomt glijdt. De achtergrond staat stil: de stippen drijven niet. Beweging maakt duidelijk wat er gebeurt; ze is nooit decoratie die wacht.</p></header>
<div class="bb-grid c2">
<div class="bb-card"><span class="bb-label">Veer · --spring</span><div class="bb-ease spring"><i></i></div><p><span class="bb-code">cubic-bezier(.22,.9,.3,1)</span> · knoppen, kaarten, chips: snel weg, zacht uitlopend, zonder doorschieten. 0,18 tot 0,22s. Alleen het logo en een losgelaten kaart veren echt door (<span class="bb-code">cubic-bezier(.34,1.56,.64,1)</span>).</p></div>
<div class="bb-card"><span class="bb-label">Glijden · --smooth</span><div class="bb-ease smooth"><i></i></div><p><span class="bb-code">cubic-bezier(.22,.8,.26,1)</span> · onthullen bij scrollen, het logo, panelen. 0,5 tot 0,9s.</p></div>
</div>
<div class="bb-card"><span class="bb-label">Vaste bewegingen</span><ul>
<li>Aanwijzen: 2px omhoog. Indrukken: kort samendrukken (scale 1,03 × 0,94, 70ms).</li>
<li>Kop: woord voor woord omhoog, 75ms na elkaar; de markering veegt eroverheen.</li>
<li>Scrollen: blokken komen 18% in beeld en schuiven dan op hun plek; bedragen tellen op.</li>
<li>Kaarten kantelen maximaal 3,5 tot 6 graden mee met de muis, met een lichtvlek.</li>
<li>"Minder beweging" aan: alles staat stil en op zijn eindstand.</li>
</ul></div>
</section>

{{-- Beeld --}}
<section class="bb-sec" id="beeld">
<header><span class="tag">11 · Beeld</span><h2>Echte spullen, echte plekken</h2><p>Foto's tonen het product zelf, in zijn eigen omgeving: een heftruck in een magazijn, een fornuis in een keuken. Daglicht of werklicht, geen studio, geen mensen als hoofdonderwerp.</p></header>
<div class="bb-grid c4">
@foreach (['machines', 'horeca', 'kantoor', 'boten'] as $image)
<img src="{{ asset('images/home/'.$image.'.jpg') }}" alt="" style="width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:14px">
@endforeach
</div>
<div class="bb-grid c2">
<div class="bb-do"><b>Wel</b>Het product groot in beeld, 4:3 bijgesneden, hoeken 14px. Ivy altijd met haar eigen ronde portret.</div>
<div class="bb-dont"><b>Niet</b>Merklogo's of reclame in beeld, stockfoto's met lachende mensen, of een beeld dat niet bij de titel past.</div>
</div>
</section>

{{-- Toon --}}
<section class="bb-sec" id="toon">
<header><span class="tag">12 · Toon</span><h2>U bent de veilingmeester</h2><p>De home spreekt de bezoeker aan met "u": zakelijk en beleefd. Korte zinnen, actieve werkwoorden, getallen in plaats van bijvoeglijke naamwoorden.</p></header>
<div class="bb-grid c3">
<div class="bb-card"><span class="bb-label">Wie doet wat</span><p>Elke stap zegt wie aan zet is: "Dat doet u", "Dat doet Ivy", "Dat doen kopers", "Dat doet Aucvy".</p></div>
<div class="bb-card"><span class="bb-label">Concreet</span><p>"In 5 minuten online", "0% opgeld", "€ 3.570 op uw rekening". Liever een getal dan "snel" of "voordelig".</p></div>
<div class="bb-card"><span class="bb-label">Eerlijk</span><p>Wat een voorbeeld is, heet zo. Kosten die erbij komen (btw, transport) staan erbij, vóór het bieden.</p></div>
</div>
<div class="bb-grid c2">
<div class="bb-do"><b>Wel</b>"U zet uw kavel in 5 minuten online, bepaalt zelf de voorwaarden en volgt elk bod."</div>
<div class="bb-dont"><b>Niet</b>Gedachtestreepjes, pijltjes in tekst, superlatieven ("de beste"), of "je" en "u" door elkaar op één pagina.</div>
</div>
</section>

{{-- Toegankelijkheid --}}
<section class="bb-sec" id="toegankelijk">
<header><span class="tag">13 · Toegankelijkheid</span><h2>Voor iedereen bruikbaar</h2></header>
<div class="bb-grid c2">
<div class="bb-card"><span class="bb-label">Focus</span><p>Een ring van 3px met 3px ruimte: lavendel (#9db9ff) op donker, navyblauw (#1f419b) op licht. Nooit weghalen.</p><a class="btn btn-white btn-sm" href="#toegankelijk" style="align-self:flex-start;outline:3px solid #1f419b;outline-offset:3px">Zo ziet focus eruit</a></div>
<div class="bb-card"><span class="bb-label">Regels</span><ul><li>Raakvlakken minimaal 44px.</li><li>Tekst op blauw: wit of #e3eaff, nooit gedimd grijs.</li><li>Iconen zonder tekst krijgen een naam (aria-label).</li><li>Animaties volgen "minder beweging".</li></ul></div>
</div>
</section>

{{-- Naar het dashboard --}}
<section class="bb-sec" id="dashboard">
<header><span class="tag">14 · Naar het dashboard</span><h2>Wat er in het dashboard verandert</h2><p>Het dashboard gebruikt al Manrope, Aucvy-blauw en pillen. Dit is wat er anders is, en wat het wordt als we het rechttrekken naar de home.</p></header>
<div class="bb-table">
<table>
<thead><tr><th>Onderdeel</th><th>Home (de norm)</th><th>Dashboard nu</th><th>Wordt</th></tr></thead>
<tbody>
<tr><td>Ondergrond</td><td>#f4f5f9</td><td class="now">#e8ecf4, iets grijzer</td><td>#f4f5f9, kaarten wit</td></tr>
<tr><td>Kopband</td><td>Marine met stippen en een blauwe gloed</td><td class="now">Navy verloop met beeld (dash-head.png)</td><td>Marine vlak met stippen, hoeken 28 tot 32px</td></tr>
<tr><td>Koppen</td><td>500, -0,05em, groot</td><td class="now">800, -0,02em</td><td>Paginakop 500, kaartkop 600; vet alleen voor bedragen</td></tr>
<tr><td>Hoofdknop</td><td>Inkt op licht, wit op blauw; 54px, 600</td><td class="now">Blauw, 44px, 700</td><td>Eén blauwe knop per scherm voor wat eerst moet (betalen, bieden, verder); de rest inkt of wit met lijn, allemaal pillen</td></tr>
<tr><td>Kaart</td><td>Hoeken 28px (paneel) of 14px (lijstkaart), blauwe lange schaduw</td><td class="now">Hoeken 16px, korte grijze schaduw</td><td>Panelen 20 tot 28px, rijen 14px, schaduw uit hoofdstuk 06</td></tr>
<tr><td>Labels</td><td>Pil met stip, wit met lijn op licht</td><td class="now">Gekleurde tag zonder stip</td><td>Sectielabels als pil met stip; status blijft gekleurd</td></tr>
<tr><td>Bovenkop</td><td>11 tot 12px, 700, hoofdletters, +0,12em</td><td class="now">12px, 800, +0,08em</td><td>Zoals de home</td></tr>
<tr><td>Velden</td><td>Zoekveld als pil met blauwe gloed</td><td class="now">Hoeken 10px</td><td>Zoekvelden als pil; formuliervelden 14px</td></tr>
<tr><td>Chips</td><td>44px, wit met lijn, actief blauw</td><td class="now">44px, actief inkt</td><td>Actief blauw, zoals bij de zoekvoorbeelden</td></tr>
<tr><td>Beweging</td><td>Veer bij aanraken, glijden bij binnenkomen</td><td class="now">Korte overgangen, geen veer</td><td>--spring en --smooth uit hoofdstuk 10</td></tr>
<tr><td>Aanspreekvorm</td><td>u</td><td class="now">je</td><td>Nog te kiezen: zie de vraag hieronder</td></tr>
</tbody>
</table>
</div>
<div class="bb-grid c2">
<div class="bb-card"><span class="bb-label">Tokens om over te nemen</span><p><span class="bb-code">--deep:#132a7c</span> <span class="bb-code">--blue:#2f6bff</span> <span class="bb-code">--blue-2:#1f4fe0</span> <span class="bb-code">--ink:#0e1526</span> <span class="bb-code">--dim:#4b556e</span> <span class="bb-code">--line:rgba(14,21,38,.1)</span> <span class="bb-code">--page:#f4f5f9</span> <span class="bb-code">--spring</span> <span class="bb-code">--smooth</span></p></div>
<div class="bb-card"><span class="bb-label">Open vraag</span><p>De home zegt "u", het dashboard en de rest van de site zeggen "je". Kiezen we voor de hele site één vorm?</p></div>
</div>
</section>

</div>
</div>
</main>

</body>
</html>
