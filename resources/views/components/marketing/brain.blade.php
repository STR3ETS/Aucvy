@props([
    'pill' => 'Je team',
    'title' => 'Een verkoopteam dat nooit slaapt.',
    'lead' => 'Zes specialisten werken samen in één brein: Aucvy. Ivy coördineert, de anderen leveren aan en jij houdt de regie.',
])

@php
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
@endphp

{{--
    Het team als cirkel om Aucvy, het brein in het midden (homeBrain): zes
    gezichten om aan te klikken, lichtpuntjes die naar de kern lopen, en
    ernaast wie er uitgelicht is met een voorbeeld van het werk. Op de home
    en op Zakelijk.
--}}
<section {{ $attributes->merge(['class' => 'd-sec d-band-grey d-bleed d-home-team', 'id' => 'zakelijk']) }} aria-labelledby="zakelijk-title"
         x-data="homeBrain({{ count($team) }})">
    <div class="d-brain-text">
        <span class="d-pill">{{ $pill }}</span>
        <h2 id="zakelijk-title">{{ $title }}</h2>
        <p class="d-sec-lead">{{ $lead }}</p>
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
