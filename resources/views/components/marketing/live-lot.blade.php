@use('App\Enums\SaleType')

@props(['lot', 'spot' => false])

{{--
    Een kavel in het blok "Nu live" op de home: groot als uitgelichte kavel
    (spot), compact als rij ernaast. Prijs, tijd en verkoopvorm komen van de
    kavel zelf. De tellers lopen via home.js (data-countdown, data-dutch); de
    server rendert een correcte begintekst voor wie zonder JavaScript kijkt.
--}}
@php
    $auction = $lot->auction;
    $isDutch = $lot->sale_type === SaleType::Dutch && $auction->hasDutchSettings();
    $isBuyNow = $lot->sale_type === SaleType::BuyNow;
    $price = $isBuyNow ? (int) ($auction->buy_now_price_cents ?? $lot->currentPriceCents()) : $lot->currentPriceCents();
    $secondsLeft = max(0, $auction->ends_at->getTimestamp() - now()->getTimestamp());
    $endsIn = $auction->ends_at->diffForHumans(['short' => true, 'parts' => 1, 'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE]);
    $euro = fn (int $cents): string => '€ '.number_format(intdiv($cents, 100), 0, ',', '.');

    [$formLabel, $priceLabel] = match (true) {
        $isDutch => ['Afslag', 'Prijs nu'],
        $isBuyNow => ['Koop direct', 'Vaste prijs'],
        default => ['Veiling', 'Huidig bod'],
    };
    $photo = $lot->media->first()?->path;
@endphp

@if ($spot)
    <a {{ $attributes->merge(['class' => 'd-live-spot']) }} href="{{ route('lots.show', $lot) }}">
        <span class="pic">
            @if ($photo)
                <img src="{{ $photo }}" alt="" loading="lazy" decoding="async">
            @endif
            <span class="form">{{ $formLabel }}</span>
            @if ($secondsLeft < 86400)
                <span class="last">Laatste kans</span>
            @endif
        </span>
        <span class="body">
            <span class="cat">{{ $lot->category?->name }}@if ($lot->location) · {{ $lot->location->city }}@endif</span>
            <strong class="title">{{ $lot->title }}</strong>
            <span class="nums meta">
                <span>
                    <span class="k">{{ $priceLabel }}</span>
                    @if ($isDutch)
                        <b class="v" data-dutch="{{ $price }}" data-dutch-start="{{ $auction->dutch_start_cents }}" data-dutch-floor="{{ $auction->dutch_floor_cents }}" data-dutch-step="{{ $auction->dutch_step_cents }}" data-dutch-interval="{{ $auction->dutch_interval_s }}" data-dutch-starts-at="{{ $auction->starts_at->toIso8601String() }}" data-dutch-now="{{ now()->toIso8601String() }}">{{ $euro($price) }}</b>
                    @else
                        <b class="v">{{ $euro($price) }}</b>
                    @endif
                </span>
                <span>
                    @if ($isDutch)
                        <span class="k">Volgende daling</span>
                        <b class="v is-time" data-dutch-timer>daalt over {{ $auction->dutch_interval_s }}s</b>
                    @else
                        <span class="k">Sluit over</span>
                        <b class="v is-time" data-countdown="{{ $secondsLeft }}" data-short>{{ $endsIn }}</b>
                    @endif
                </span>
                @if (! $isDutch && ! $isBuyNow)
                    <span>
                        <span class="k">Biedingen</span>
                        <b class="v">{{ $auction->bid_count }}</b>
                    </span>
                @endif
            </span>
            <span class="foot">
                @if ($lot->hasValueEstimate())
                    <span class="atlas"><img src="{{ asset('images/agents/atlas.jpg') }}" alt="" width="28" height="28"><span>Atlas waardeert <b>{{ $euro((int) $lot->value_min_cents) }} tot {{ $euro((int) $lot->value_max_cents) }}</b></span></span>
                @endif
                <span class="go">Bekijk kavel <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></span>
            </span>
        </span>
    </a>
@else
    <a {{ $attributes->merge(['class' => 'd-live-row']) }} href="{{ route('lots.show', $lot) }}">
        <span class="pic">
            @if ($photo)
                <img src="{{ $photo }}" alt="" loading="lazy" decoding="async">
            @endif
        </span>
        <span class="txt">
            <span class="cat">{{ $formLabel }}@if ($lot->category) · {{ $lot->category->name }}@endif</span>
            <strong class="title">{{ $lot->title }}</strong>
            <span class="meta">
                @if ($isDutch)
                    <b class="price" data-dutch="{{ $price }}" data-dutch-start="{{ $auction->dutch_start_cents }}" data-dutch-floor="{{ $auction->dutch_floor_cents }}" data-dutch-step="{{ $auction->dutch_step_cents }}" data-dutch-interval="{{ $auction->dutch_interval_s }}" data-dutch-starts-at="{{ $auction->starts_at->toIso8601String() }}" data-dutch-now="{{ now()->toIso8601String() }}">{{ $euro($price) }}</b>
                    <span class="time" data-dutch-timer>daalt over {{ $auction->dutch_interval_s }}s</span>
                @else
                    <b class="price">{{ $euro($price) }}</b>
                    <span class="time"><x-v4.icon name="clock" :size="13" stroke="2" /> <span data-countdown="{{ $secondsLeft }}" data-short>{{ $endsIn }}</span></span>
                @endif
            </span>
        </span>
    </a>
@endif
