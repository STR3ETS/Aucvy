@props(['tabs' => [], 'bids' => null, 'title' => 'De handel van dit moment'])

{{--
    Het blok "Nu live" (LiveShowcase): per tab een uitgelichte kavel met een
    lopende klok en vier kavels ernaast, en eronder de laatste biedingen. Op
    de home en op het categorie-overzicht.
--}}
@php
    $liveTabs = $tabs;
    $latestBids = $bids ?? collect();
    $firstTab = array_key_first($liveTabs);
    $bidEuro = fn (int $cents): string => '€ '.number_format(intdiv($cents, 100), 0, ',', '.');
@endphp

<div class="d-live-block" x-data="{ tab: @js($firstTab) }">
    <div class="d-home-head">
        <div>
            <span class="d-home-label"><i aria-hidden="true"></i>Nu live</span>
            <h2 id="live-title">{{ $title }}</h2>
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
</div>
