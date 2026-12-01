@props(['lots', 'category' => null, 'buyNow' => false])

@php
    // Een echte kavel uit de lijst, met foto, stand en de waarde-indicatie van Atlas. Liefst een die nog loopt.
    $hasPhoto = fn ($lot): bool => $lot->media->isNotEmpty() && $lot->auction !== null;
    $isOpen = fn ($lot): bool => ! $lot->auction->isClosed() && $lot->auction->ends_at?->isFuture();
    $heroLot = $lots->first(fn ($lot): bool => $hasPhoto($lot) && $isOpen($lot)) ?? $lots->first($hasPhoto);
    $heroOpen = $heroLot !== null && $isOpen($heroLot);
    $heroPrice = $heroLot === null ? 0 : ($buyNow ? ($heroLot->auction->buy_now_price_cents ?? $heroLot->currentPriceCents()) : $heroLot->currentPriceCents());
    $euro = fn (int $cents): string => '€ '.number_format(intdiv($cents, 100), 0, ',', '.');
    $ivyOn = (bool) config('aucvy.ai.enabled') && \App\Ivy\Chat\IvyFlags::on('ivy.enabled');
@endphp

{{-- Zwevende kaarten voor de veilingen, een categorie en direct kopen. Decoratief; de kavels staan in de lijst eronder. --}}
<div class="d-floats" aria-hidden="true">
    @if ($heroLot)
        <div class="d-fc p1">
            <img class="d-fc-img" src="{{ $heroLot->media->first()->path }}" alt="">
            <span class="d-fc-t is-clamp">{{ $heroLot->title }}</span>
            <div class="d-fc-sb" style="margin-top:8px">
                <div><span class="d-fc-k">{{ $buyNow ? 'Vaste prijs' : 'Huidige stand' }}</span><span class="d-fc-v" style="font-size:22px">{{ $euro($heroPrice) }}</span></div>
                @if ($buyNow)
                    <span class="d-fc-pill">Direct kopen</span>
                @elseif ($heroOpen)
                    <span class="d-fc-pill is-live">Sluit {{ $heroLot->auction->ends_at->diffForHumans() }}</span>
                @endif
            </div>
        </div>
    @endif

    @if ($buyNow)
        <div class="d-fc p2 is-dark">
            <span class="d-fc-k">Zo werkt koop direct</span>
            <ul class="d-fc-list">
                <li><span>Prijs</span><b>Vast</b></li>
                <li><span>Wachttijd</span><b>Geen</b></li>
                <li><span>Opgeld</span><b>€ 0</b></li>
                <li><span>Betalen</span><b>Binnen {{ (int) config('aucvy.orders.payment_deadline_hours') }} u</b></li>
            </ul>
        </div>
    @elseif ($heroLot?->mayShowValueComparison())
        <div class="d-fc p2 is-dark">
            <span class="d-fc-k">Waarde-indicatie van Atlas</span>
            <span class="d-fc-t" style="margin-top:6px;font-size:17px">{{ $euro((int) $heroLot->value_min_cents) }} tot {{ $euro((int) $heroLot->value_max_cents) }}</span>
            <div class="d-fc-bar" style="--w:{{ max(8, min(100, (int) round(100 * ($heroPrice - $heroLot->value_min_cents) / max(1, $heroLot->value_max_cents - $heroLot->value_min_cents)))) }}%"><i></i></div>
            <span class="d-fc-k" style="margin-top:8px">Opgeld voor kopers: € 0</span>
        </div>
    @else
        <div class="d-fc p2 is-dark">
            <span class="d-fc-k">Opgeld voor kopers</span>
            <span class="d-fc-v" style="font-size:40px">€ 0</span>
            <span class="d-fc-k">Alle kosten staan erbij voordat je biedt.</span>
        </div>
    @endif

    <div class="d-fc p3">
        @if ($buyNow)
            <div class="d-fc-row">
                <span class="d-fc-ic is-ok d-fc-pop"><x-v4.icon name="shopping-bag" :size="18" stroke="2.2" /></span>
                <div><span class="d-fc-t">Geen biedstrijd</span><span class="d-fc-k">Je koopt meteen, tegen de prijs die er staat.</span></div>
            </div>
        @elseif ($category)
            <div class="d-fc-row">
                <span class="d-fc-ic d-fc-pop"><x-v4.icon name="bell" :size="18" stroke="2.2" /></span>
                <div><span class="d-fc-t">Alert voor {{ $category->name }}</span><span class="d-fc-k">Je hoort het als er iets nieuws live gaat.</span></div>
            </div>
        @elseif ($ivyOn)
            <div class="d-fc-row">
                <img class="d-fc-face" src="{{ asset('images/agents/ivy.jpg') }}" alt="">
                <div><span class="d-fc-k">Vraag het Ivy</span><span class="d-fc-t">"Een koelcel onder de € 1.000"</span></div>
            </div>
        @else
            <div class="d-fc-row">
                <span class="d-fc-ic is-deep d-fc-pop"><x-v4.icon name="shield-check" :size="18" stroke="2.2" /></span>
                <div><span class="d-fc-t">Geverifieerde verkopers</span><span class="d-fc-k">KVK en identiteit gecontroleerd.</span></div>
            </div>
        @endif
    </div>
</div>
