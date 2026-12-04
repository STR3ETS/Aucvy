@props([
    'text' => 'Begin met één foto. Een concept maken kan zonder account. Publiceren doe je met een geverifieerd zakelijk account.',
    'primary' => 'Start met één foto',
    'primaryUrl' => null,
    'secondary' => 'Hoe het werkt',
    'secondaryUrl' => null,
])

{{--
    De afsluitende band van een sitepagina: over de volle breedte, helderblauw
    met het plusjesveld, zodat hij loskomt van de donkere voettekst eronder.
    Links de vraag met twee ronde knoppen, rechts het team dat klaarstaat. De
    kop komt uit de slot; zonder slot staat er de vaste vraag.
--}}
<section class="d-cta d-bleed" aria-label="Aan de slag">
    <canvas class="dots" x-data="dotField" aria-hidden="true"></canvas>
    <div class="d-cta-text">
        <h2>@if ($slot->isEmpty())Wat staat er <span class="g">bij jou stil?</span>@else{{ $slot }}@endif</h2>
        <p>{{ $text }}</p>
        <div class="d-cta-actions">
            <a class="btn btn-white" href="{{ $primaryUrl ?? route('sell') }}">{{ $primary }} <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            <a class="btn btn-outline-white" href="{{ $secondaryUrl ?? route('how-it-works') }}">{{ $secondary }}</a>
        </div>
    </div>
    <div class="d-cta-team">
        <div class="d-cta-faces" aria-hidden="true">
            @foreach (['ivy', 'atlas', 'nova', 'finn', 'flow', 'lex'] as $agent)
                <img src="{{ asset('images/agents/'.$agent.'.jpg') }}" alt="" width="44" height="44" loading="lazy">
            @endforeach
        </div>
        <strong>Ivy en haar team staan klaar</strong>
        <ul>
            @foreach (['Gratis plaatsen', 'Zonder jouw akkoord gaat niets live', 'Betalen bij resultaat'] as $point)
                <li><i aria-hidden="true"><x-v4.icon name="check" :size="11" stroke="3.2" /></i>{{ $point }}</li>
            @endforeach
        </ul>
    </div>
</section>
