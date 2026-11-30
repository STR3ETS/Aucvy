@use('App\Support\Money\Money')
@use('App\Enums\SaleType')

@php
    // De zes vragen onderaan, ook als FAQPage voor zoekmachines.
    $faqSchema = [
        ['Betaal ik als koper opgeld?', 'Nee. Bij Aucvy betaalt u als koper 0% veilingcommissie. Er komt geen opgeld boven op uw bod.'],
        ['Welke kosten kunnen er wel bij komen?', 'Eventuele btw en transport- of servicekosten. Die ziet u duidelijk voordat u biedt.'],
        ['Wat betaal ik als verkoper?', 'Een verkoopprovisie die begint bij 15% en afneemt naarmate uw verkoopomzet via Aucvy groeit. Vooraf is duidelijk welk bedrag wordt ingehouden en wat u ontvangt.'],
        ['Wie beheert de veiling?', 'U zelf. U zet uw aanbod online, bepaalt de verkoopvoorwaarden en volgt de biedingen vanuit uw dashboard. Aucvy regelt de technologie.'],
        ['Wat doet Ivy?', 'Ivy is uw digitale veilingassistent. Zij ondersteunt bij het maken van kavels, omschrijvingen, prijsadvies en promotie.'],
        ['Hoe en wanneer word ik uitbetaald?', 'De koper betaalt via Aucvy. Na levering of ontvangstbevestiging wordt de transactie vrijgegeven, de provisie automatisch ingehouden en het restant via de betaalpartner aan u uitbetaald, met een overzichtelijke afrekening.'],
    ];

    // De foto per hoofdcategorie, uit het ontwerp.
    $categoryImages = [
        'machines-techniek' => 'machines.jpg',
        'horeca-keuken' => 'horeca.jpg',
        'kantoor-inventaris' => 'kantoor.jpg',
        'voertuigen-transport' => 'voertuigen.jpg',
        'bouw-materieel' => 'bouw.jpg',
        'winkel-voorraad' => 'winkel.jpg',
        'boten-recreatie' => 'boten.jpg',
        'elektronica' => 'elektronica.jpg',
    ];
    $arrow = '<svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>';
@endphp

{{--
    De home, ontwerp D ("Word zelf veilingmeester"), uit aucvy-homepage.zip.
    Een eigen document met een eigen stylesheet en script (resources/css/home-d.css
    en resources/js/home-d.js), los van de rest van de site, zodat het ontwerp
    precies blijft zoals het is aangeleverd. Het aanbod en de categorieën komen
    uit de database; de overige blokken zijn de voorbeelden uit het ontwerp en
    dragen daar het label "Voorbeeld". De bouwstenen staan op /brandbook.
--}}
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<x-head.meta title="Aucvy: word zelf veilingmeester, zonder opgeld"
    description="Zet uw kavel in 5 minuten online, bepaal zelf de voorwaarden en volg elk bod. Ivy helpt bij elke stap, en kopers betalen 0% opgeld." :canonical="route('home')" />
<x-seo.site-schema />
<x-seo.schema :data="[
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn (array $item): array => ['@type' => 'Question', 'name' => $item[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item[1]]], $faqSchema),
]" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<x-head.icons />
{{-- De animaties wachten op de klasse js; die staat er meteen, niet pas als het script geladen is. --}}
<script>document.documentElement.classList.add('js')</script>
@vite(['resources/css/home-d.css', 'resources/js/home-d.js'])
</head>
<body>

<div class="prog" aria-hidden="true"></div>
<div class="bgfx" aria-hidden="true"><i></i><i></i><i></i></div>
<div id="cg" aria-hidden="true"></div>
<a class="skip" href="#hoofdinhoud">Naar de hoofdinhoud</a>
<header class="top" id="topbar">
<div class="wrap">
<a class="brand" id="brand" href="#hoofdinhoud">
<svg class="mk" aria-hidden="true" width="30" height="30" viewBox="0 0 48 48" fill="none"><g class="gv"><path class="l1" d="M8.8 40.8 L24 10" stroke="currentColor" stroke-width="10" stroke-linecap="round"></path><path class="l2" d="M24 10 L39.2 40.8" stroke="currentColor" stroke-width="10" stroke-linecap="round"></path></g><circle class="dt" cx="24" cy="35.6" r="6.9" fill="currentColor"></circle></svg>
<span>Aucvy</span>
</a>
<nav class="nav" aria-label="Hoofdmenu">
<a href="#kavels">Veilingen</a>
<a href="#verkopen">Hoe het werkt</a>
<a href="#vergelijk">Vergelijk</a>
<a href="#prijzen">Prijzen</a>
<a href="#reviews">Reviews</a>
<a href="#vragen">Vragen</a>
</nav>
<div class="top-cta">@auth<a class="login" href="{{ auth()->user()->is_staff ? url('/admin') : route('dashboard') }}">Dashboard</a>@else<a class="login" href="{{ route('login') }}">Inloggen</a>@endauth<a class="btn btn-white btn-sm" href="{{ route('sell') }}">Start uw veiling</a></div>
</div>
</header>

<main id="hoofdinhoud" tabindex="-1">

<div class="heroband" id="heroband">
<div class="dotwrap" aria-hidden="true"><div class="dots"></div><div class="dots glow" id="dotglow"></div></div>
<section class="hero" id="hero">
<div class="wrap">
<div class="center">
<span class="tag st" style="--i:0">Voor kopers altijd 0% opgeld</span>
<h1 class="kin" aria-label="Word zelf veilingmeester. Snel, duidelijk en eenvoudig. Zonder opgeld.">
<span aria-hidden="true" class="ln"><span class="m"><span class="w" style="--w:0">Word</span></span> <span class="m"><span class="w" style="--w:1">zelf</span></span></span>
<span aria-hidden="true" class="ln"><span class="hl"><span class="m"><span class="w" style="--w:3">veilingmeester.</span></span></span></span>
<span aria-hidden="true" class="ln l3"><span class="m"><span class="w" style="--w:8">Snel,</span></span> <span class="m"><span class="w" style="--w:9">duidelijk</span></span> <span class="m"><span class="w" style="--w:10">en</span></span> <span class="m"><span class="w" style="--w:11">eenvoudig.</span></span> <span class="m"><span class="w" style="--w:12">Zonder</span></span> <span class="m"><span class="w" style="--w:13"><span class="strike">opgeld</span>.</span></span><svg class="okc" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="12" fill="#17a36b"></circle><path d="m6.8 12.4 3.4 3.4 7-7.4" stroke="#fff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>
</h1>
<p class="sub st" style="--i:16">U zet uw kavel in 5 minuten online, bepaalt zelf de voorwaarden en volgt elk bod. Ivy helpt u bij elke stap. Uw kopers betalen wat ze bieden, zonder toeslag.</p>
<div class="btns st" style="--i:18;justify-content:center">
<a class="btn btn-white" href="{{ route('sell') }}">Start uw veiling <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg></a>
<a class="btn btn-glass" href="{{ route('lots.index') }}">Bekijk de veilingen</a>
</div>
<a class="greviews st" style="--i:20" href="#reviews" aria-label="Voorbeeld: 4,8 op Google uit 127 reviews"><span class="pfs"><svg class="pf" viewBox="0 0 36 36" aria-hidden="true"><circle cx="18" cy="18" r="18" fill="#dbe6ff"></circle><path d="M9 17c0-7 3-11 9-11s9 4 9 11v12 H9Z" fill="#3a2a1e"></path><circle cx="18" cy="17" r="6.6" fill="#f1c9a5"></circle><path d="M11.4 15c1-5 3.4-6.6 6.6-6.6s5.600 1.600 6.600 6.600c-3 0-5-1-6.600-3-1.600 2-3.600 3-6.600 3Z" fill="#3a2a1e"></path><path d="M5 36c1-8 6-11 13-11s12 3 13 11Z" fill="#1f419b"></path></svg><svg class="pf" viewBox="0 0 36 36" aria-hidden="true"><circle cx="18" cy="18" r="18" fill="#ffe9c7"></circle><path d="M9 17c0-7 3-11 9-11s9 4 9 11v2 H9Z" fill="#1b1b1b"></path><circle cx="18" cy="17" r="6.6" fill="#e0a97e"></circle><path d="M11.4 15c1-5 3.4-6.6 6.6-6.6s5.600 1.600 6.600 6.600c-3 0-5-1-6.600-3-1.600 2-3.600 3-6.600 3Z" fill="#1b1b1b"></path><path d="M5 36c1-8 6-11 13-11s12 3 13 11Z" fill="#0e1526"></path></svg><svg class="pf" viewBox="0 0 36 36" aria-hidden="true"><circle cx="18" cy="18" r="18" fill="#e6e2ff"></circle><path d="M9 17c0-7 3-11 9-11s9 4 9 11v12 H9Z" fill="#b5651d"></path><circle cx="18" cy="17" r="6.6" fill="#f6d7bd"></circle><path d="M11.4 15c1-5 3.4-6.6 6.6-6.6s5.600 1.600 6.600 6.600c-3 0-5-1-6.600-3-1.600 2-3.600 3-6.600 3Z" fill="#b5651d"></path><path d="M5 36c1-8 6-11 13-11s12 3 13 11Z" fill="#2f6bff"></path></svg><svg class="pf" viewBox="0 0 36 36" aria-hidden="true"><circle cx="18" cy="18" r="18" fill="#d9f3e6"></circle><path d="M9 17c0-7 3-11 9-11s9 4 9 11v2 H9Z" fill="#2b1d14"></path><circle cx="18" cy="17" r="6.6" fill="#c68a5e"></circle><path d="M11.4 15c1-5 3.4-6.6 6.6-6.6s5.600 1.600 6.600 6.600c-3 0-5-1-6.600-3-1.600 2-3.600 3-6.600 3Z" fill="#2b1d14"></path><path d="M5 36c1-8 6-11 13-11s12 3 13 11Z" fill="#17a36b"></path></svg></span><span class="gs"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2.5 2.9 6.2 6.8.9-5 4.7 1.3 6.7L12 17.7 5.900 21l1.300-6.700-5-4.700 6.800-.900Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2.5 2.9 6.2 6.8.9-5 4.7 1.3 6.7L12 17.7 5.900 21l1.300-6.700-5-4.700 6.800-.900Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2.5 2.9 6.2 6.8.9-5 4.7 1.3 6.7L12 17.7 5.900 21l1.300-6.700-5-4.700 6.800-.900Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2.5 2.9 6.2 6.8.9-5 4.7 1.3 6.7L12 17.7 5.900 21l1.300-6.700-5-4.700 6.800-.900Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2.5 2.9 6.2 6.8.9-5 4.7 1.3 6.7L12 17.7 5.900 21l1.300-6.700-5-4.700 6.800-.900Z"></path></svg></span><b>4,8 op Google</b><span class="sep">·</span><span>127 reviews</span><em>Voorbeeld</em></a>
</div>
<div class="frame st" style="--i:6">
<div class="vid">
<video id="pitch" src="{{ asset('videos/home/pitch.mp4') }}" poster="{{ asset('images/home/poster.jpg') }}" preload="none" playsinline aria-label="Aucvy-pitch: zelf veilen zonder opgeld voor kopers"></video>
<button class="playbtn" id="playbtn" type="button" aria-label="Speel de Aucvy-pitch af"><i><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l11-6.5a1 1 0 0 0 0-1.72l-11-6.5A1 1 0 0 0 8 5.5Z"></path></svg></i><span>Bekijk de pitch<small>1 min 26</small></span></button>
</div>
</div>
</div>
</section>
</div>

<div class="wrap lt">
<ul class="kern2 rv" id="prijzen">
<li><div class="k2-top"><span>Voor kopers</span><span class="k2-v v1" aria-hidden="true"><s>opgeld</s><i>€ 0</i></span></div><b>0%</b><h3>opgeld</h3><p>Uw bod is uw prijs.</p></li>
<li><div class="k2-top"><span>Voor verkopers</span><span class="k2-v v2" aria-hidden="true"><i></i><i></i><i></i></span></div><b>15%</b><h3>startprovisie</h3><p>Daalt naarmate uw omzet groeit.</p></li>
<li><div class="k2-top"><span>Zelf veilen</span><span class="k2-v v3" aria-hidden="true"><i></i><em>Foto</em><em>Tekst</em><em>Online</em></span></div><b>5<small>min</small></b><h3>en uw kavel staat online</h3><p>Foto maken, Ivy helpt met de rest.</p></li>
</ul>
<div class="mq rv" aria-label="Deze bedrijven gingen u voor">
<p>Deze bedrijven gingen u voor <em>Voorbeeldnamen</em></p>
<div class="mq-track"><div class="mq-run"><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 3v18M3 12h18"></path></svg>Noordkade Horeca</span><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20 12 4l8 16Z"></path></svg>Veldhoek Machines</span><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="4"></rect><path d="M9 9h6v6H9Z"></path></svg>Lumeo Kantoor</span><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h18M13 6l6 6-6 6"></path></svg>Brinkhaven Transport</span><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V8l8-4 8 4v12"></path></svg>Staalwijk Bouw</span><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v4M12 18v4M2 12h4M18 12h4"></path></svg>Polderlicht Retail</span><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16c3 3 6 3 9 0s6-3 9 0M3 9c3 3 6 3 9 0s6-3 9 0"></path></svg>Meerzicht Jachten</span><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 3 5 14h6l-1 7 8-11h-6Z"></path></svg>Kwartier Elektronica</span></div><div class="mq-run" aria-hidden="true"><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 3v18M3 12h18"></path></svg>Noordkade Horeca</span><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20 12 4l8 16Z"></path></svg>Veldhoek Machines</span><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="4"></rect><path d="M9 9h6v6H9Z"></path></svg>Lumeo Kantoor</span><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h18M13 6l6 6-6 6"></path></svg>Brinkhaven Transport</span><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V8l8-4 8 4v12"></path></svg>Staalwijk Bouw</span><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v4M12 18v4M2 12h4M18 12h4"></path></svg>Polderlicht Retail</span><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16c3 3 6 3 9 0s6-3 9 0M3 9c3 3 6 3 9 0s6-3 9 0"></path></svg>Meerzicht Jachten</span><span class="logo-slot"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 3 5 14h6l-1 7 8-11h-6Z"></path></svg>Kwartier Elektronica</span></div></div>
</div>
</div>

<section class="sec lt" id="kavels" style="padding-top:56px">
<div class="wrap">
<div class="panel rv">
<div class="smq" aria-label="Net verkocht (voorbeelden)"><div class="smq-h"><i></i>Net verkocht<em>Voorbeeld</em></div><div class="smq-track"><div class="smq-run"><span class="smq-i"><img src="{{ asset('images/home/horeca.jpg') }}" alt="" loading="lazy"><span><b>Combisteamer</b><small>Verkocht voor <strong>€ 2.150</strong> · opgeld € 0</small></span></span><span class="smq-i"><img src="{{ asset('images/home/bouw.jpg') }}" alt="" loading="lazy"><span><b>Graaflaadmachine</b><small>Verkocht voor <strong>€ 18.900</strong> · opgeld € 0</small></span></span><span class="smq-i"><img src="{{ asset('images/home/kantoor.jpg') }}" alt="" loading="lazy"><span><b>Zes werkplekken</b><small>Verkocht voor <strong>€ 1.320</strong> · opgeld € 0</small></span></span><span class="smq-i"><img src="{{ asset('images/home/voertuigen.jpg') }}" alt="" loading="lazy"><span><b>Bestelbus, 2019</b><small>Verkocht voor <strong>€ 9.400</strong> · opgeld € 0</small></span></span><span class="smq-i"><img src="{{ asset('images/home/winkel.jpg') }}" alt="" loading="lazy"><span><b>Palletstelling, 12 meter</b><small>Verkocht voor <strong>€ 780</strong> · opgeld € 0</small></span></span><span class="smq-i"><img src="{{ asset('images/home/elektronica.jpg') }}" alt="" loading="lazy"><span><b>Set van acht monitoren</b><small>Verkocht voor <strong>€ 640</strong> · opgeld € 0</small></span></span><span class="smq-i"><img src="{{ asset('images/home/boten.jpg') }}" alt="" loading="lazy"><span><b>Sloep met buitenboordmotor</b><small>Verkocht voor <strong>€ 6.250</strong> · opgeld € 0</small></span></span><span class="smq-i"><img src="{{ asset('images/home/machines.jpg') }}" alt="" loading="lazy"><span><b>Elektrische heftruck</b><small>Verkocht voor <strong>€ 7.100</strong> · opgeld € 0</small></span></span></div><div class="smq-run" aria-hidden="true"><span class="smq-i"><img src="{{ asset('images/home/horeca.jpg') }}" alt="" loading="lazy"><span><b>Combisteamer</b><small>Verkocht voor <strong>€ 2.150</strong> · opgeld € 0</small></span></span><span class="smq-i"><img src="{{ asset('images/home/bouw.jpg') }}" alt="" loading="lazy"><span><b>Graaflaadmachine</b><small>Verkocht voor <strong>€ 18.900</strong> · opgeld € 0</small></span></span><span class="smq-i"><img src="{{ asset('images/home/kantoor.jpg') }}" alt="" loading="lazy"><span><b>Zes werkplekken</b><small>Verkocht voor <strong>€ 1.320</strong> · opgeld € 0</small></span></span><span class="smq-i"><img src="{{ asset('images/home/voertuigen.jpg') }}" alt="" loading="lazy"><span><b>Bestelbus, 2019</b><small>Verkocht voor <strong>€ 9.400</strong> · opgeld € 0</small></span></span><span class="smq-i"><img src="{{ asset('images/home/winkel.jpg') }}" alt="" loading="lazy"><span><b>Palletstelling, 12 meter</b><small>Verkocht voor <strong>€ 780</strong> · opgeld € 0</small></span></span><span class="smq-i"><img src="{{ asset('images/home/elektronica.jpg') }}" alt="" loading="lazy"><span><b>Set van acht monitoren</b><small>Verkocht voor <strong>€ 640</strong> · opgeld € 0</small></span></span><span class="smq-i"><img src="{{ asset('images/home/boten.jpg') }}" alt="" loading="lazy"><span><b>Sloep met buitenboordmotor</b><small>Verkocht voor <strong>€ 6.250</strong> · opgeld € 0</small></span></span><span class="smq-i"><img src="{{ asset('images/home/machines.jpg') }}" alt="" loading="lazy"><span><b>Elektrische heftruck</b><small>Verkocht voor <strong>€ 7.100</strong> · opgeld € 0</small></span></span></div></div></div>
<div class="offer first">
<span class="tag">Aanbod</span>
<div class="offer-top">
<div><h3>Het aanbod van dit moment</h3><p>Kavels van geverifieerde verkopers, met de waarde-indicatie van Atlas erbij.</p></div>
<div class="lot-nav"><a href="{{ route('lots.index') }}">Alle veilingen bekijken <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg></a><button class="ln prev" type="button" aria-label="Vorige kavels"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m14 6-6 6 6 6"></path></svg></button><button class="ln next" type="button" aria-label="Volgende kavels"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m10 6 6 6-6 6"></path></svg></button></div>
</div>
<div class="lots" id="lotrack" tabindex="0" aria-label="Aanbod, bladeren met de pijltjestoetsen">
@php
    $euro = fn (int $cents): string => '€ '.number_format($cents / 100, 0, ',', '.');
@endphp
@forelse ($featured as $index => $lot)
    @php
        $isBuyNow = $lot->sale_type === SaleType::BuyNow;
        $isDutch = $lot->sale_type === SaleType::Dutch;
        $price = $isBuyNow ? (int) ($lot->auction?->buy_now_price_cents ?? $lot->currentPriceCents()) : $lot->currentPriceCents();
        $isLive = $lot->auction !== null && ! $lot->auction->isClosed();
        $photo = $lot->media->first()?->path;
        $parentSlug = $lot->category?->parent?->slug ?? $lot->category?->slug;
        $fallback = asset('images/home/'.($categoryImages[$parentSlug] ?? 'machines.jpg'));
        $position = $lot->hasValueEstimate() && $lot->value_max_cents > $lot->value_min_cents
            ? max(4, min(96, (int) round(($price - $lot->value_min_cents) / ($lot->value_max_cents - $lot->value_min_cents) * 100)))
            : null;
    @endphp
    <a @class(['lot', 'rv', 'islive' => $isLive]) style="--i:{{ $index % 4 }}" href="{{ route('lots.show', $lot) }}">
        <span class="ph"><img src="{{ $photo ?? $fallback }}" alt="{{ $lot->title }}" @if ($index > 0) loading="lazy" @endif><span class="pilltag">{{ $isBuyNow ? 'Koop direct' : ($isDutch ? 'Afslag' : 'Veiling') }}</span>@if ($isLive)<span class="pilltag live"><i></i>Nu live</span>@endif</span>
        <span class="bd">
            <span class="meta">{{ collect([$lot->category?->name, $lot->location?->city])->filter()->implode(' · ') }}</span>
            <b class="t">{{ $lot->title }}</b>
            <span class="pr"><span><small>{{ $isBuyNow ? 'Vaste prijs' : ($isDutch ? 'Prijs nu' : 'Huidig bod') }}</small><strong>{{ $euro($price) }}</strong></span><span class="zero">Opgeld € 0</span></span>
            @if ($position !== null)
                <span class="atlas"><small>Waarde-indicatie van Atlas</small><span class="bar" style="--p:{{ $position }}%"><i></i></span><span class="ends"><b>{{ $euro($lot->value_min_cents) }}</b><b>{{ $euro($lot->value_max_cents) }}</b></span></span>
            @endif
            <span class="go">{{ $isBuyNow ? 'Koop direct' : ($isDutch ? 'Bekijk de afslag' : 'Bied mee') }} {!! $arrow !!}</span>
        </span>
    </a>
@empty
    <p class="offer-note">Er loopt op dit moment niets. <a href="{{ route('sell') }}">Plaats als eerste een kavel {!! $arrow !!}</a></p>
@endforelse
</div>
<p class="offer-note">Elke kavel komt van een geverifieerde verkoper, met de waarde-indicatie van Atlas erbij. Kopers betalen geen opgeld. <a href="{{ route('sell') }}">Plaats uw eigen kavel {!! $arrow !!}</a></p>
<div class="seek">
<div class="panel-top"><span class="tag">Zoeken</span><h2>Waar bent u naar op zoek?</h2><p>Vraag het Ivy in uw eigen woorden, of kies een categorie.</p></div>
<div class="ivybox">
<form class="ivysearch" id="ivysearch" role="search" method="GET" action="{{ route('lots.index') }}" data-sell="{{ route('sell') }}">
<img src="{{ asset('images/home/ivy.jpg') }}" alt="">
<input id="iq" name="q" type="search" autocomplete="off" enterkeyhint="search" aria-label="Zoek met Ivy" placeholder="Vraag het Ivy: wat zoekt u?">
<button class="btn btn-blue btn-sm" type="submit"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 4.5 4.5"></path></svg><span>Zoek met Ivy</span></button>
</form>
<div class="ivychips"><span>Probeer:</span><button type="button" data-q="heftruck">heftruck</button><button type="button" data-q="horeca tot € 2.000">horeca tot € 2.000</button><button type="button" data-q="koeling">koeling</button><button type="button" data-q="kantoor">kantoor</button></div>
<p class="ivyres" id="ivyres" aria-live="polite" hidden></p>
</div>
<div class="cats">
@foreach ($categories as $index => $category)
    @php $count = (int) ($categoryTotals[$category->id] ?? 0); @endphp
    <a @class(['cat', 'rv', 'has' => $count > 0]) style="--i:{{ $index % 4 }}" href="{{ route('lots.category', $category) }}"><span class="ph"><img src="{{ asset('images/home/'.($categoryImages[$category->slug] ?? 'machines.jpg')) }}" alt="" loading="lazy"></span><span class="ft"><b>{{ $category->name }}</b><small>{{ $count === 1 ? '1 kavel' : $count.' kavels' }}</small></span></a>
@endforeach
</div>
</div>
</div>
</div>
</div>
</section>

<section class="sec lightsec" id="verkopen">
<div class="wrap">
<div class="stepblock"><div class="dots" aria-hidden="true"></div><div class="dots glow" aria-hidden="true"></div>
<div class="center">
<span class="tag rv">Hoe werkt Aucvy?</span>
<h2 class="rv" style="--i:1;max-width:900px">Eén foto. Ivy doet het werk. U houdt de regie.</h2>
<p class="sub rv" style="--i:2;max-width:700px">U doet zelf twee dingen: een foto maken en uw veiling live zetten. Het schrijfwerk, de waarde-indicatie en de afrekening gaan vanzelf.</p>
</div>
<div class="bento story lt">

<article class="cell c5 rv">
<div class="who"><span class="num">01<i>/ 05</i></span><span class="role me">Dat doet u</span></div>
<h3>U maakt een foto van wat u wilt verkopen.</h3>
<p>Van één machine tot een complete bedrijfsinventaris. Foto’s maken en uploaden, meer hoeft u niet aan te leveren.</p>
<div class="mini sc1">
<div class="phone"><img src="{{ asset('images/home/machines.jpg') }}" alt=""><i class="flash"></i><span class="vf"></span></div>
<div class="up"><b>Foto ontvangen</b><span class="track"><i></i></span><small>Ivy kijkt met u mee</small></div>
</div>
</article>

<article class="cell c7 rv" style="--i:1">
<div class="who"><span class="num">02<i>/ 05</i></span><span class="role">Dat doet Ivy</span></div>
<h3>Ivy herkent het en schrijft uw kavel.</h3>
<p>Uw digitale veilingassistent herkent wat u aanbiedt, maakt de kavelteksten en geeft een onderbouwde waarde-indicatie.</p>
<div class="mini sc2">
<div class="ivyline"><img src="{{ asset('images/home/ivy.jpg') }}" alt=""><span>Opgesteld door Ivy · voorbeeld</span></div>
<div class="fld f1"><small>Titel</small><b class="type">Elektrische heftruck, 2,5 ton</b></div>
<div class="fld f2"><small>Kaveltekst</small><b class="type" style="font-weight:500">Gebruikt, goede staat, 3.800 draaiuren…</b></div>
<div class="fld f3 hi"><small>Waarde-indicatie</small><b>€ 6.500 – € 8.200</b></div>
<em>Voorbeeld</em>
</div>
</article>

<article class="cell c7 rv">
<div class="who"><span class="num">03<i>/ 05</i></span><span class="role me">Dat doet u</span></div>
<h3>U controleert, kiest de startprijs en zet uw veiling live.</h3>
<p>U houdt de regie over de gegevens en de verkoopvoorwaarden. Meer mensen bereiken? Deel uw kavels direct op uw social media.</p>
<div class="mini sc3">
<ul>
<li><i><svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7"></path></svg></i>Gegevens gecontroleerd</li>
<li><i><svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7"></path></svg></i>Startprijs bepaald</li>
<li><i><svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7"></path></svg></i>Verkoopvoorwaarden ingesteld</li>
</ul>
<div class="golive"><span class="b1">Zet veiling live</span><span class="b2">● Uw veiling is live</span></div>
<div class="share"><span>Gedeeld op uw socials</span><span>Klanten en volgers kijken mee</span></div>
</div>
</article>

<article class="cell c5 rv" style="--i:1" id="kopen">
<div class="who"><span class="num">04<i>/ 05</i></span><span class="role">Dat doen kopers</span></div>
<h3>Kopers bieden, zonder opgeld.</h3>
<p>0% veilingcommissie boven op het bod. Het bod is dus de prijs.</p>
<div class="mini bodvid"><video id="bodvid" src="{{ asset('videos/home/bod.mp4') }}" poster="{{ asset('images/home/bod_poster.jpg') }}" muted loop playsinline preload="metadata" aria-label="Animatie: bij een bod van € 10.000 betaalt u elders € 11.600 met 16% opgeld, via Aucvy € 10.000. U bespaart in dit voorbeeld € 1.600."></video><p class="fine">Bedragen exclusief btw. Eventuele btw en transport- of servicekosten ziet u duidelijk voordat u biedt.</p></div>
<form class="mini calc" id="calc" novalidate hidden>
<label class="calc-label" for="bid">Wat wilt u bieden? Zie direct wat u betaalt.</label>
<div class="bidbar"><img src="{{ asset('images/home/ivy.jpg') }}" alt=""><input id="bid" inputmode="decimal" autocomplete="off" value="€ 10.000" aria-describedby="fine"></div>
<div class="chips" role="group" aria-label="Voorbeeldbedragen">
<button type="button" class="chip" data-v="2500" aria-pressed="false">€ 2.500</button>
<button type="button" class="chip" data-v="10000" aria-pressed="true">€ 10.000</button>
<button type="button" class="chip" data-v="50000" aria-pressed="false">€ 50.000</button>
</div>
<div class="cmp" aria-live="polite">
<div class="old"><small>Veiling met opgeld</small><b id="oldTotal">€ 11.600</b><span>bod + 16% opgeld*</span></div>
<div class="new"><small>Via Aucvy</small><b id="newTotal">€ 10.000</b><span>bod + 0% opgeld</span></div>
</div>
<div class="save"><span>U bespaart in dit voorbeeld</span><b id="saving">€ 1.600</b></div>
<p class="fine" id="fine">*Voorbeeldpercentage ter illustratie; opgeld verschilt per veilinghuis. Bedragen exclusief btw. Eventuele btw en transport- of servicekosten ziet u duidelijk voordat u biedt.</p>
</form>
</article>

<article class="cell c12 rv">
<div class="who"><span class="num">05<i>/ 05</i></span><span class="role">Dat doet Aucvy</span></div>
<div class="s5">
<div class="s5-t">
<h3>Verkocht? De afrekening gaat vanzelf.</h3>
<p>De koper betaalt via Aucvy. Na vrijgave wordt uw verkoopprovisie automatisch verrekend en ontvangt u de resterende opbrengst. Hoe meer omzet u via Aucvy draait, hoe lager uw provisie.</p>
<a class="btn btn-white" href="{{ route('sell') }}" style="margin-top:10px;align-self:flex-start">Start uw eigen veiling <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg></a>
</div>
<div class="mini bill">
<em>Voorbeeld</em>
<dl><div><dt>Verkoopbedrag</dt><dd>€ 4.200</dd></div><div><dt>Provisie 15%</dt><dd>− € 630</dd></div></dl>
<div class="net"><span>U ontvangt</span><b data-count="3570" data-prefix="€ ">€ 3.570</b></div>
</div>
<div class="mini stepfig">
<svg viewBox="0 0 600 190" role="img" aria-label="Provisie daalt in stappen naarmate de omzet groeit, vanaf 15 procent">
<path class="area" d="M0 46H200V98H400V142H600V190H0Z"></path>
<path class="line" pathLength="100" d="M0 46H200V98H400V142H600"></path>
<circle class="pt" cx="0" cy="46" r="7"></circle><circle class="pt" cx="200" cy="98" r="7"></circle><circle class="pt" cx="400" cy="142" r="7"></circle>
<text x="0" y="28" class="v1">15%</text><text x="216" y="80" class="v2">lager</text><text x="416" y="124" class="v2">nog lager</text>
<text x="14" y="180" class="ax">Start</text><text x="216" y="180" class="ax">Staffel 2</text><text x="416" y="180" class="ax">Staffel 3</text>
</svg>
</div>
</div>
</article>

</div>
</div>
</div>
</section>

<section class="sec lt" id="mobiel">
<div class="wrap">
<div class="mob">
<div class="pm rv" id="pm" data-step="1" aria-hidden="true">
<div class="dev"><div class="ph2">
<div class="sb"><span>9:41</span><svg aria-hidden="true" width="46" height="12" viewBox="0 0 46 12" fill="currentColor"><rect x="0" y="7" width="3" height="5" rx="1"/><rect x="5" y="5" width="3" height="7" rx="1"/><rect x="10" y="2.5" width="3" height="9.5" rx="1"/><rect x="15" y="0" width="3" height="12" rx="1"/><rect x="25" y="1" width="18" height="10" rx="3" fill="none" stroke="currentColor" stroke-width="1.2"/><rect x="27" y="3" width="12" height="6" rx="1.5"/><rect x="44" y="4" width="2" height="4" rx="1"/></svg></div>
<div class="scr s1"><h4>Foto</h4><div class="shot"><img src="{{ asset('images/home/machines2x.jpg') }}" alt=""><span class="vf2"></span><i class="fl"></i></div><div class="roll"><span class="on"><img src="{{ asset('images/home/machines2x.jpg') }}" alt=""></span><span><img src="{{ asset('images/home/machines2x.jpg') }}" alt="" style="object-position:0% 60%"></span><span><img src="{{ asset('images/home/machines2x.jpg') }}" alt="" style="object-position:100% 40%"></span><span class="add">+</span></div><small class="cnt">Foto 1 van 4</small><span class="shutter"></span></div>
<div class="scr s2"><h4>Bewerken</h4><div class="shot"><img src="{{ asset('images/home/machines2x.jpg') }}" alt=""><span class="crop"></span></div><div class="sl">Helderheid<span><i></i></span></div><div class="tools"><b>Bijsnijden</b><b>Belichting</b><b>Rechtzetten</b></div></div>
<div class="scr s3"><h4>Inspreken</h4><div class="mic"><svg aria-hidden="true" width="40" height="40" style="color:#fff" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="3" width="6" height="11" rx="3"></rect><path d="M5 11a7 7 0 0 0 14 0M12 18v3"></path></svg></div><div class="wave"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div><p class="said"><span>“Elektrische heftruck, tweeënhalve ton,</span><br><span>goede staat, 3.800 draaiuren.”</span></p><div class="made"><img src="{{ asset('images/home/ivy.jpg') }}" alt="">Ivy maakt er uw kaveltekst van</div></div>
<div class="scr s4"><h4>Waarde</h4><div class="lotm"><img src="{{ asset('images/home/machines.jpg') }}" alt=""><span><b>Elektrische heftruck, 2,5 ton</b><small>Kaveltekst klaar</small></span></div><div class="val"><small>Waarde-indicatie</small><b>€ 6.500 – € 8.200</b><span class="rng"><i></i></span><em>Voorbeeld</em></div></div>
<div class="scr s5"><h4>Delen</h4><div class="lotm"><img src="{{ asset('images/home/machines.jpg') }}" alt=""><span><b>Elektrische heftruck, 2,5 ton</b><small>Uw veiling is live</small></span></div><div class="sheet"><p>Deel uw kavel</p><div class="chan"><span><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="3"></rect><path d="M8 9h8M8 13h8M8 17h5"></path></svg>Tijdlijn</span><span><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v8M8 12h8"></path></svg>Verhaal</span><span><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v11H9l-5 4Z"></path></svg>Bericht</span></div><div class="toast"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7"></path></svg>Gedeeld op uw socials</div></div></div>
</div></div>
<div class="fc fc1"><span class="dots5"><i></i><i></i><i></i><i></i><i></i></span><b>Stap <span id="fcn">1</span> van 5</b></div>
<div class="fc fc2"><img src="{{ asset('images/home/ivy.jpg') }}" alt=""><span><small>Ivy</small><b>Kaveltekst geschreven</b></span></div>
<div class="fc fc3"><span><small>Waarde-indicatie · voorbeeld</small><b>€ 6.500 – € 8.200</b></span></div>
<div class="fc fc4"><i class="ok"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7"></path></svg></i><span><small>Uw veiling</small><b>Live en gedeeld</b></span></div>
</div>
<div class="feat">
<span class="tag rv" style="align-self:flex-start">Alles vanaf uw telefoon</span>
<h2 class="rv" style="--i:1">Van foto tot social media, <em>binnen enkele minuten.</em></h2>
<p class="sub rv" style="--i:2">Uw telefoon is genoeg. U fotografeert, Ivy doet het schrijfwerk, en uw kavel staat online en op uw socials.</p>
<ol class="rv auto" id="flist" style="--i:3"><li><button type="button" class="fbtn" data-go="1" aria-current="true"><span class="ic"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h3l2-3h6l2 3h3v11H4Z"></path><circle cx="12" cy="13" r="3.5"></circle></svg></span><span><b>Fotografeer uw kavel</b><span class="d">Maak met uw telefoon een foto van wat u wilt verkopen.</span></span><i class="bar2"></i></button></li><li><button type="button" class="fbtn" data-go="2" aria-current="false"><span class="ic"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3v15h15"></path><path d="M3 6h15v15"></path></svg></span><span><b>Bewerk de foto</b><span class="d">Snijd bij en verbeter het beeld, direct op uw telefoon.</span></span><i class="bar2"></i></button></li><li><button type="button" class="fbtn" data-go="3" aria-current="false"><span class="ic"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="3" width="6" height="11" rx="3"></rect><path d="M5 11a7 7 0 0 0 14 0M12 18v3"></path></svg></span><span><b>Spreek uw tekst in</b><span class="d">Vertel wat u aanbiedt. Ivy maakt er de kaveltekst van.</span></span><i class="bar2"></i></button></li><li><button type="button" class="fbtn" data-go="4" aria-current="false"><span class="ic"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5M4 19h16"></path><path d="m8 15 4-5 3 3 4-6"></path></svg></span><span><b>Krijg een waarde-indicatie</b><span class="d">Een onderbouwde waarde-indicatie bij uw kavel.</span></span><i class="bar2"></i></button></li><li><button type="button" class="fbtn" data-go="5" aria-current="false"><span class="ic"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="12" r="2.6"></circle><circle cx="17" cy="6" r="2.6"></circle><circle cx="17" cy="18" r="2.6"></circle><path d="m8.3 10.8 6.4-3.6M8.3 13.2l6.4 3.6"></path></svg></span><span><b>Deel op uw social media</b><span class="d">Zet uw kavel direct door en bereik uw eigen klanten en volgers.</span></span><i class="bar2"></i></button></li></ol>
</div>
</div>
</div>
</section>

<section class="how" id="vergelijk">
<div class="wrap">
<div class="how-in"><div class="dots" aria-hidden="true"></div><div class="dots glow" aria-hidden="true"></div>
<div class="how-l">
<div class="head">
<span class="tag rv">Oud tegenover nieuw</span>
<h2 class="rv" style="--i:1">Zo werken oude platformen. En zo werkt Aucvy.</h2>
<p class="sub rv" style="--i:2">Dezelfde veiling, zonder opgeld, zonder tussenpartij die de planning bepaalt en zonder schrijfwerk.</p>
<a class="btn btn-white rv" style="--i:3" href="{{ route('sell') }}">Start uw eigen veiling <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg></a>
</div>
</div>
<div class="vs2 rv">
<table>
<caption class="sr">Oude platformen vergeleken met Aucvy</caption>
<thead><tr><td></td><th scope="col">Oude platformen</th><th scope="col" class="au">Aucvy</th></tr></thead>
<tbody>
<tr><th scope="row">Kosten voor de koper</th><td class="ol"><span><i class="x" aria-hidden="true"></i><s>+16%* opgeld boven op het bod</s></span></td><td class="au"><span><i class="v" aria-hidden="true"></i><span><b>0% opgeld</b>, het bod is de prijs</span></span></td></tr>
<tr><th scope="row">Wie de veiling organiseert</th><td class="ol"><span><i class="x" aria-hidden="true"></i><s>Het veilinghuis plant voor u</s></span></td><td class="au"><span><i class="v" aria-hidden="true"></i><span><b>U zelf</b>, wanneer u wilt</span></span></td></tr>
<tr><th scope="row">Uw kavel online zetten</th><td class="ol"><span><i class="x" aria-hidden="true"></i><s>Aanmelden, beschrijven, afstemmen</s></span></td><td class="au"><span><i class="v" aria-hidden="true"></i><span><b>Eén foto</b>, Ivy schrijft de tekst</span></span></td></tr>
<tr><th scope="row">Wie u bereikt</th><td class="ol"><span><i class="x" aria-hidden="true"></i><s>Alleen bezoekers van het platform</s></span></td><td class="au"><span><i class="v" aria-hidden="true"></i><span><b>Ook uw eigen netwerk</b> via social media</span></span></td></tr>
</tbody>
</table>
<p class="vs-note">*Voorbeeldpercentage ter illustratie. Opgeld en werkwijze verschillen per veilinghuis.</p>
</div>
</div>
</div>
</section>

<section class="sec lt" id="afhandeling">
<div class="wrap">
<div class="head">
<span class="tag rv">Betaling en uitbetaling</span>
<h2 class="rv" style="--i:1;max-width:760px">Van gewonnen kavel tot uitbetaling</h2>
<p class="sub rv" style="--i:2;max-width:640px">Zodra de transactie gereed is voor uitbetaling, wordt de verkopersprovisie automatisch ingehouden en het restant uitbetaald.</p>
</div>
<div class="pay" id="pay" data-a="0">
<div class="pay-line" aria-hidden="true"><i></i><b></b></div>
<ol class="flow2">
<li class="rv"><span class="node">1</span><div class="pv pv1"><span><small>Betaling koper</small><b>€ 4.200</b></span><i class="ok"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7"></path></svg></i></div><h3>Koper betaalt</h3><p>De betaling wordt gekoppeld aan de gewonnen kavel.</p></li>
<li class="rv" style="--i:1"><span class="node">2</span><div class="pv pv2"><span class="sw"><i></i></span><span><small>Na levering of ontvangst</small><b class="t0">In afwachting</b><b class="t1">Vrijgegeven</b></span></div><h3>Transactie wordt vrijgegeven</h3><p>Na levering of ontvangstbevestiging, volgens de afgesproken voorwaarden.</p></li>
<li class="rv" style="--i:2"><span class="node">3</span><div class="pv pv3"><span class="split"><i class="a">U ontvangt</i><i class="b">15%</i></span><small>Provisie automatisch ingehouden: − € 630</small></div><h3>Provisie wordt verrekend</h3><p>Het toepasselijke verkoperstarief wordt automatisch ingehouden.</p></li>
<li class="rv" style="--i:3"><span class="node">4</span><div class="pv pv4"><span><small>Op uw rekening</small><b id="payout">€ 3.570</b></span><i class="ok"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7"></path></svg></i></div><h3>Verkoper ontvangt de opbrengst</h3><p>Het restant wordt uitbetaald, met een overzichtelijke afrekening.</p></li>
</ol>
<p class="pay-note">Bedragen zijn een voorbeeld bij een verkoop van € 4.200 en 15% provisie.</p>
</div>
</div>
</section>

<section class="sec lt" id="reviews">
<div class="wrap">
<div class="head">
<span class="tag rv">Reviews en zekerheid</span>
<h2 class="rv" style="--i:1;max-width:760px">Weet met wie u handelt.</h2>
<p class="sub rv" style="--i:2;max-width:640px">Elke verkoper heeft een profiel met verificatie, reviews en een Trust Index. Zo ziet u vooraf met wie u zaken doet.</p>
</div>
<div class="pcar rv" id="pcar">
<div class="pcar-dots" aria-hidden="true"><i class="on"></i><i></i><i></i><i></i></div>
<div class="pcar-vp"><div class="pcar-track" id="pctrack" tabindex="0" aria-label="Reviews (voorbeelden)">
<article class="pc"><img src="{{ asset('images/home/horeca.jpg') }}" alt="" loading="lazy"><span class="pc-ex">Voorbeeldreview</span><div class="pc-b"><div class="pc-st" role="img" aria-label="5 van 5 sterren"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg></div><p>“Onze oude keukeninventaris stond binnen een middag online. Ivy schreef de teksten, ik hoefde alleen foto’s te maken.”</p><b>Sanne de Wit</b><span>Eigenaar · Brasserie De Kade</span><small>Verkoper · RVS kooklijn · oktober 2026</small></div></article>
<article class="pc"><img src="{{ asset('images/home/machines.jpg') }}" alt="" loading="lazy"><span class="pc-ex">Voorbeeldreview</span><div class="pc-b"><div class="pc-st" role="img" aria-label="5 van 5 sterren"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg></div><p>“Ik betaal precies wat ik bied. Geen opgeld achteraf, dat rekent een stuk makkelijker.”</p><b>Mark Jansen</b><span>Inkoper · Jansen Bouw &amp; Verhuur</span><small>Koper · Elektrische heftruck · november 2026</small></div></article>
<article class="pc"><img src="{{ asset('images/home/kantoor.jpg') }}" alt="" loading="lazy"><span class="pc-ex">Voorbeeldreview</span><div class="pc-b"><div class="pc-st" role="img" aria-label="4 van 5 sterren"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 2.700 5.800 6.300.800-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.800Z"></path></svg></div><p>“Zelf de veiling beheren beviel goed. De uitbetaling kwam met een duidelijke afrekening erbij.”</p><b>Fatima El Amrani</b><span>Office manager · Studio Noordlicht</span><small>Verkoper · Kantoorinventaris · september 2026</small></div></article>
<article class="pc pc-prof"><span class="pc-ex">Voorbeeldprofiel</span><div class="pc-b"><small class="top">Zo ziet een verkopersprofiel eruit</small><div class="pc-seller"><i>BI</i><div><b>Bakker Interieur B.V.</b><span>Geverifieerd · 4,7 · 12 reviews · 18 verkopen</span></div></div><em>Trust Index 93</em><ul><li><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.500 4.500 4.500L19 7"></path></svg>Geverifieerde verkopers</li><li><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.500 4.500 4.500L19 7"></path></svg>Vastgelegde biedhistorie</li><li><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.500 4.500 4.500L19 7"></path></svg>Geschilroute bij problemen</li></ul></div></article>
</div>
<button class="pcar-n prev" type="button" aria-label="Vorige"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m14 6-6 6 6 6"></path></svg></button><button class="pcar-n next" type="button" aria-label="Volgende"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m10 6 6 6-6 6"></path></svg></button></div>
<div class="pcar-cta"><a class="btn btn-blue" href="{{ route('sell') }}">Start uw veiling</a></div>
</div>
<p class="rev-note rv">De drie reviews en het verkopersprofiel zijn voorbeelden met verzonnen namen. Hier komen de echte reviews van geverifieerde transacties te staan.</p>
</div>
</section>

<section class="cta">
<div class="wrap">
<div class="cta-in rv"><div class="dots" aria-hidden="true"></div><div class="dots glow" aria-hidden="true"></div>
<div class="cta-t">
<h2>U bent de veilingmeester. <span>Uw aanbod, uw voorwaarden, uw opbrengst.</span></h2>
<div class="btns"><a class="btn btn-white" href="{{ route('sell') }}">Start uw veiling <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg></a><a class="btn btn-glass" href="{{ route('lots.index') }}">Bekijk de veilingen</a></div>
</div>
<div class="cta-vis" aria-hidden="true">
<div class="cv cv2"><img src="{{ asset('images/home/ivy.jpg') }}" alt=""><span><b>Ivy</b>Uw kaveltekst en waarde-indicatie staan klaar.</span></div>
<div class="cv cv1"><span class="cv-top"><span class="cv-live"><i></i>Uw veiling is live</span><span class="cv-ex">Voorbeeld</span></span>
<span class="cv-l">Hoogste bod</span><b class="cv-bid" data-count="12850" data-prefix="€ ">€ 12.850</b>
<span class="cv-row"><span>Opgeld koper</span><em>€ 0</em></span><span class="cv-row"><span>Bieders</span><strong>9</strong></span></div>
<div class="cv cv3"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7"></path></svg>0% opgeld</div>
</div>
</div>
</div>
</section>

<section class="sec lt" id="vragen">
<div class="wrap">
<div class="faq2">
<div class="faq-l">
<span class="tag rv">Vragen</span>
<h2 class="rv" style="--i:1">Goed om te weten</h2>
<p class="sub rv" style="--i:2">De zes vragen die kopers en verkopers het vaakst stellen, kort beantwoord.</p>
<a class="faq-help rv" style="--i:3" href="{{ route('sell') }}"><img src="{{ asset('images/home/ivy.jpg') }}" alt=""><span><b>Liever meteen beginnen?</b><small>Ivy helpt u stap voor stap bij uw eerste kavel.</small></span><i aria-hidden="true"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg></i></a>
</div>
<div class="faq rv" style="--i:1">
<details name="faq" open><summary>Betaal ik als koper opgeld?<i aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"></path></svg></i></summary><p>Nee. Bij Aucvy betaalt u als koper 0% veilingcommissie. Er komt geen opgeld boven op uw bod.</p></details>
<details name="faq"><summary>Welke kosten kunnen er wel bij komen?<i aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"></path></svg></i></summary><p>Eventuele btw en transport- of servicekosten. Die ziet u duidelijk voordat u biedt.</p></details>
<details name="faq"><summary>Wat betaal ik als verkoper?<i aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"></path></svg></i></summary><p>Een verkoopprovisie die begint bij 15% en afneemt naarmate uw verkoopomzet via Aucvy groeit. Vooraf is duidelijk welk bedrag wordt ingehouden en wat u ontvangt.</p></details>
<details name="faq"><summary>Wie beheert de veiling?<i aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"></path></svg></i></summary><p>U zelf. U zet uw aanbod online, bepaalt de verkoopvoorwaarden en volgt de biedingen vanuit uw dashboard. Aucvy regelt de technologie.</p></details>
<details name="faq"><summary>Wat doet Ivy?<i aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"></path></svg></i></summary><p>Ivy is uw digitale veilingassistent. Zij ondersteunt bij het maken van kavels, omschrijvingen, prijsadvies en promotie.</p></details>
<details name="faq"><summary>Hoe en wanneer word ik uitbetaald?<i aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"></path></svg></i></summary><p>De koper betaalt via Aucvy. Na levering of ontvangstbevestiging wordt de transactie vrijgegeven, de provisie automatisch ingehouden en het restant via de betaalpartner aan u uitbetaald, met een overzichtelijke afrekening.</p></details>
</div>
</div>
</div>
</section>

<footer class="foot">
<div class="dots" aria-hidden="true"></div>
<div class="dots glow" aria-hidden="true"></div>
<svg class="ribbon" aria-hidden="true" viewBox="0 0 1440 620" preserveAspectRatio="none"><path d="M-40 430 C 180 300, 330 250, 470 330 S 700 560, 900 470 S 1180 120, 1330 60 L 1500 40 L 1500 300 C 1380 330, 1280 420, 1120 520 S 760 700, 560 560 S 300 430, 60 600 L -40 640 Z"></path></svg>
<div class="wrap foot-in">
<div class="foot-cta rv">
<h2>Word zelf veilingmeester.</h2>
<div class="btns"><a class="btn btn-white" href="{{ route('sell') }}">Start uw eigen veiling <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg></a><a class="btn btn-glass" href="{{ route('lots.index') }}">Bekijk de veilingen</a></div>
</div>
<div class="foot-grid rv">
<div class="foot-brand">
<a class="fbrand" href="#hoofdinhoud"><svg aria-hidden="true" width="34" height="34" viewBox="0 0 48 48" fill="none"><path d="M8.8 40.8 L24 10 L39.2 40.8" stroke="currentColor" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"></path><circle cx="24" cy="35.6" r="6.9" fill="currentColor"></circle></svg><span>Aucvy</span></a>
<p>Uw digitale veilingplatform. Zelf veilen, met hulp van Ivy, en voor kopers altijd 0% opgeld.</p>
<ul>
<li>0% opgeld voor kopers</li>
<li>Zelf uw veiling beheren</li>
<li>Betaling automatisch afgehandeld</li>
</ul>
</div>
<nav aria-label="Ontdek"><h3>Ontdek</h3><a href="{{ route('lots.index') }}">Live veilingen</a><a href="{{ route('lots.buy-now') }}">Direct kopen</a><a href="{{ route('categories.index') }}">Categorieën</a><a href="{{ route('how-it-works') }}#kopen">Hoe bieden werkt</a></nav><nav aria-label="Verkopen"><h3>Verkopen</h3><a href="{{ route('business') }}">Zakelijk verkopen</a><a href="{{ route('sell') }}">Kavel plaatsen</a><a href="{{ route('selling.guide') }}">Verkooproute</a><a href="{{ route('pricing') }}">Prijzen</a><a href="{{ route('verification.overview') }}">Verificatie</a></nav><nav aria-label="Hulp"><h3>Hulp</h3><a href="{{ route('assurance') }}">Zekerheid</a><a href="{{ route('faq') }}">Veelgestelde vragen</a><a href="{{ route('blog.index') }}">Blog</a><a href="{{ route('contact') }}">Contact</a></nav><nav aria-label="Account"><h3>Account</h3>@auth<a href="{{ auth()->user()->is_staff ? url('/admin') : route('dashboard') }}">Dashboard</a><a href="{{ route('account.settings') }}">Instellingen</a>@else<a href="{{ route('login') }}">Inloggen</a><a href="{{ route('register') }}">Registreren</a>@endauth</nav>
</div>
<div class="foot-bar">
<span>© {{ now()->year }} Aucvy B.V.</span>
<div><a href="{{ route('legal.terms') }}">Voorwaarden</a><a href="{{ route('legal.privacy') }}">Privacy</a><a href="{{ route('legal.cookies') }}">Cookies</a></div>
<span>Gebouwd door <a href="https://eazyonline.nl" target="_blank" rel="noopener noreferrer">Eazyonline</a></span>
</div>
</div>
</footer>

</main>

<div class="dock">
<a class="btn btn-white" href="{{ route('lots.index') }}">Kopen</a>
<a class="btn btn-blue" href="{{ route('sell') }}">Start uw veiling</a>
</div>


</body>
</html>
