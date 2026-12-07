@php
    $words = [1 => 'Eén', 'Twee', 'Drie', 'Vier', 'Vijf', 'Zes', 'Zeven', 'Acht', 'Negen', 'Tien', 'Elf', 'Twaalf'];
    $amount = $roots->count();
    $worlds = ($words[$amount] ?? (string) $amount).' '.($amount === 1 ? 'wereld.' : 'werelden.');
@endphp

{{--
    Het categorie-overzicht (ontwerp van november): de hoofdcategorieën als
    fotovlakken, de eerste groot. Elke kaart toont het aantal zichtbare kavels
    en de subcategorieën als links; de foto komt uit het aanbod en anders uit
    het ontwerp. Daaronder wat er nu onder de hamer gaat.
--}}
<x-layouts.public title="Categorieën" eyebrow="Ontdek"
    meta-title="Alle categorieën zakelijke goederen · Aucvy"
    description="Van machines en voertuigen tot horeca, kantoor en bouw: alle categorieën zakelijke goederen op Aucvy, met het aantal lopende kavels per categorie.">
    <x-slot:headline>{{ $worlds }} <span class="g">Eén veilinghuis.</span></x-slot:headline>
    <x-slot:lead>
        <p style="margin:0">{{ $amount }} hoofdcategorieën, elk met eigen subcategorieën en specificaties. Klik door naar het aanbod of zoek meteen in je eigen woorden.</p>
        <div class="page-actions" style="margin-top:18px">
            <a class="btn btn-primary" href="{{ route('lots.index') }}">Alle veilingen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            <a class="btn btn-outline-white" href="{{ route('dashboard.alerts') }}">Alert instellen</a>
        </div>
        <div class="d-hero-trust">
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Geverifieerde</b>&nbsp;verkopers</span>
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Waarde-indicatie</b>&nbsp;van Atlas</span>
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Geen opgeld</b>&nbsp;voor kopers</span>
        </div>
    </x-slot:lead>
    <x-slot:actions>
        @php
            // De zwevende kaarten tonen de categorie met de meeste kavels, met zijn foto.
            $topRoot = $roots->sortByDesc(fn ($root): int => (int) ($totals[$root->id] ?? 0))->first();
            $topPhoto = $topRoot ? ($covers[$topRoot->id] ?? (file_exists(public_path('images/design/cat-'.$topRoot->slug.'.jpg')) ? asset('images/design/cat-'.$topRoot->slug.'.jpg') : null)) : null;
            $topTotal = $topRoot ? (int) ($totals[$topRoot->id] ?? 0) : 0;
            $alertRoot = $roots->first(fn ($root): bool => ! $root->is($topRoot));
        @endphp
        @if ($topRoot)
            <div class="d-floats" aria-hidden="true">
                <div class="d-fc p1">
                    @if ($topPhoto)
                        <img class="d-fc-img" src="{{ $topPhoto }}" alt="">
                    @endif
                    <div class="d-fc-sb"><span class="d-fc-t">{{ $topRoot->name }}</span><span class="d-fc-pill is-live">{{ $topTotal }} {{ $topTotal === 1 ? 'kavel' : 'kavels' }}</span></div>
                </div>
                <div class="d-fc p2 is-dark">
                    <span class="d-fc-k">Zoek in je eigen woorden</span>
                    <span class="d-fc-t" style="margin-top:6px">"Ik zoek {{ mb_strtolower($topRoot->children->first()?->name ?? $topRoot->name) }}"</span>
                    @if ($topRoot->children->isNotEmpty())
                        <div class="d-fc-chips">
                            @foreach ($topRoot->children->take(3) as $child)
                                <span>{{ $child->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
                @if ($alertRoot)
                    <div class="d-fc p3">
                        <div class="d-fc-row">
                            <span class="d-fc-ic d-fc-pop"><x-v4.icon name="bell" :size="18" stroke="2.2" /></span>
                            <div><span class="d-fc-t">Nieuw in {{ $alertRoot->name }}</span><span class="d-fc-k">Je alert heeft iets gevonden.</span></div>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </x-slot:actions>

    {{-- Het witte vel over de kop, zoals op de home en de veilingen: zoeken, de categorieën als kaarten en de alert. --}}
    <section class="d-lots-sheet d-cats-sheet" aria-labelledby="cats-title">
        <div class="d-home-head">
            <h2 id="cats-title">Waar ben je naar op zoek?</h2>
            <a class="more" href="{{ route('lots.index') }}">Alle veilingen <x-v4.icon name="arrow-right" :size="14" stroke="2.4" /></a>
        </div>

        <form method="GET" action="{{ route('lots.index') }}" class="d-lots-search" role="search">
            <label>
                <x-v4.icon name="search" :size="20" stroke="2.2" />
                <span class="sr-only">Zoeken</span>
                <input type="search" name="q" placeholder="Zoek in je eigen woorden, bijvoorbeeld: een koelcel in Utrecht">
            </label>
            <button type="submit" class="btn btn-primary">Zoeken</button>
        </form>

        <div class="d-cats-grid">
            @foreach ($roots as $root)
                @php
                    $photo = 'images/design/cat-'.$root->slug.'.jpg';
                    $cover = $covers[$root->id] ?? (file_exists(public_path($photo)) ? asset($photo) : null);
                    $total = (int) ($totals[$root->id] ?? 0);
                @endphp
                <article class="d-cat-card">
                    <a class="d-cat-card-pic" href="{{ route('lots.category', $root) }}" tabindex="-1" aria-hidden="true">
                        @if ($cover)
                            <img src="{{ $cover }}" alt="" loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}">
                        @endif
                        <span>{{ $total }} {{ $total === 1 ? 'kavel' : 'kavels' }}</span>
                    </a>
                    <div class="d-cat-card-text">
                        <h3><a href="{{ route('lots.category', $root) }}">{{ $root->name }} <x-v4.icon name="arrow-right" :size="16" stroke="2.4" /></a></h3>
                        @if ($root->children->isNotEmpty())
                            <ul>
                                @foreach ($root->children as $child)
                                    <li><a href="{{ route('lots.category', $child) }}">{{ $child->name }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="d-cats-alert">
            <span class="d-cats-alert-ic" aria-hidden="true"><x-v4.icon name="bell" :size="20" stroke="2.2" /></span>
            <div>
                <strong>Niet gevonden wat je zoekt?</strong>
                <span>Stel een alert in. Komt er iets nieuws, dan hoor je het.</span>
            </div>
            <a class="btn btn-white" href="{{ route('dashboard.alerts') }}">Alert instellen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
        </div>
    </section>

    {{-- Nu live: hetzelfde blok als op de home. --}}
    <section class="d-sec d-band-grey d-bleed d-cats-live" aria-labelledby="live-title">
        <x-marketing.live-block :tabs="$liveTabs ?? []" :bids="$latestBids ?? collect()" title="Dit gaat nu onder de hamer." />
    </section>

    <x-marketing.cta text="Waarde-indicaties, de kosten vooraf en zien wat er hot is. Rondkijken en volgen kan zonder verificatie."
        primary="Ontdek de veilingen" :primary-url="route('lots.index')"
        secondary="Hoe bieden werkt" :secondary-url="route('how-it-works').'#kopen'">
        Slim bieden. <span class="g">Weten waar je aan toe bent.</span>
    </x-marketing.cta>
</x-layouts.public>
