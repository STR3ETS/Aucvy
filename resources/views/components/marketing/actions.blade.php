@props([
    'primary',
    'primaryUrl',
    'secondary',
    'secondaryUrl',
    // Op een marine vlak is de tweede knop doorzichtig wit, op licht een witte pil met lijn.
    'dark' => false,
    'center' => false,
])

{{-- Twee knoppen onder een sectie van de website: een hoofdknop en een tweede weg. --}}
<div @class(['sd-actions', 'is-center' => $center])>
    <a class="btn btn-primary" href="{{ $primaryUrl }}">{{ $primary }} <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
    <a class="btn {{ $dark ? 'btn-outline-white' : 'btn-outline' }}" href="{{ $secondaryUrl }}">{{ $secondary }}</a>
</div>
