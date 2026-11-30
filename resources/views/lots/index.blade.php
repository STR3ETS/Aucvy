@use('App\Lots\LotFilters')

@php
    // Een categoriepagina heeft een eigen kop; de lijst eronder is dezelfde.
    $categoryPage ??= null;

    // De zoektitel en -beschrijving per soort lijst: een categorie, direct kopen of alle veilingen.
    [$seoTitle, $seoDescription] = match (true) {
        $categoryPage !== null => [
            $categoryPage->name.': zakelijke veilingen en kavels · Aucvy',
            'Bied op '.mb_strtolower($categoryPage->name).' van bedrijven: alle lopende kavels in '.$categoryPage->name.' op Aucvy, met de stand, de sluittijd en een waarde-indicatie.',
        ],
        request()->routeIs('lots.buy-now') => [
            'Direct kopen tegen een vaste prijs · Aucvy',
            'Zakelijke goederen die je meteen koopt tegen een vaste prijs, zonder te bieden. Van geverifieerde verkopers, met een waarde-indicatie per kavel.',
        ],
        default => [
            'Veilingen: machines, inventaris en bedrijfsgoederen · Aucvy',
            'Alle lopende zakelijke veilingen op Aucvy: machines, horeca, kantoor, bouw en meer, van geverifieerde verkopers en met een waarde-indicatie per kavel.',
        ],
    };
@endphp

@if ($categoryPage)
    @push('head')
        <x-seo.breadcrumbs :items="array_values(array_filter([
            ['Aucvy', route('home')],
            ['Veilingen', route('lots.index')],
            $categoryPage->parent ? [$categoryPage->parent->name, route('lots.category', $categoryPage->parent)] : null,
            [$categoryPage->name, route('lots.category', $categoryPage)],
        ]))" />
    @endpush
@endif

<x-layouts.public :title="$pageTitle ?? ($categoryPage?->name ?? 'Veilingen')" :meta-title="$seoTitle" :description="$seoDescription" :eyebrow="$categoryPage ? 'Categorie' : 'Ontdek'" :noindex="$noindex ?? false"
    :intro="$pageIntro ?? 'Kavels van geverifieerde verkopers, met de waarde-indicatie van Ivy erbij. Zoek, filter of vraag het gewoon in je eigen woorden.'">

    @if ($categoryPage)
        @php
            // Het laatste woord van de naam krijgt het verloop, zoals in het ontwerp.
            $nameWords = explode(' ', $categoryPage->name);
            $lastWord = array_pop($nameWords);
            $leadNames = ($categoryPage->is($categoryRoot) ? $categoryRoot->children : collect())
                ->pluck('name')->map(fn (string $name): string => mb_strtolower($name));
        @endphp
        <x-slot:crumbs>
            <a href="{{ route('categories.index') }}">Categorieën</a> <span aria-hidden="true">/</span>
            @unless ($categoryPage->is($categoryRoot))
                <a href="{{ route('lots.category', $categoryRoot) }}">{{ $categoryRoot->name }}</a> <span aria-hidden="true">/</span>
            @endunless
            <span>{{ $categoryPage->name }}</span>
        </x-slot:crumbs>
        <x-slot:headline>{{ implode(' ', $nameWords) }} <span class="g">{{ $lastWord }}.</span></x-slot:headline>
        <x-slot:lead>
            <p style="margin:0">{{ $leadNames->isNotEmpty() ? ucfirst($leadNames->join(', ', ' en ')).' van geverifieerde verkopers.' : 'Kavels van geverifieerde verkopers, met de waarde-indicatie van Atlas erbij.' }}</p>
            <div class="page-actions" style="margin-top:18px">
                <a class="btn btn-primary" href="{{ route('dashboard.alerts') }}">Alert instellen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
                <a class="btn btn-outline-white" href="{{ route('categories.index') }}">Alle categorieën</a>
            </div>
            <div class="d-hero-trust">
                <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Geen opgeld</b>&nbsp;voor kopers</span>
                <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Waarde-indicatie</b>&nbsp;bij de kavels</span>
                <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Bezichtigen</b>&nbsp;waar het kan</span>
            </div>
        </x-slot:lead>
        <x-slot:actions>
            <x-marketing.hero-ivy
                :question="'Wat staat er nu in '.$categoryPage->name.'?'"
                answer="Ik laat zien wat er live staat, met de waarde-indicatie van Atlas erbij. Is de zekerheid daarvan laag? Dan raden we een bezichtiging aan."
                :chips="['Toon alles', 'Plan een kijkdag', 'Wat kost transport?']" />
        </x-slot:actions>
    @elseif (! isset($pageTitle))
        {{-- De kop van november: één gradientwoord, twee knoppen, drie beloftes en Ivy als voorbeeldgesprek. --}}
        <x-slot:headline>Veilingen van <span class="g">geverifieerde verkopers.</span></x-slot:headline>
        <x-slot:lead>
            <p style="margin:0">Elke kavel met de waarde-indicatie van Atlas erbij. Zoek, filter of vraag het gewoon in je eigen woorden.</p>
            <div class="page-actions" style="margin-top:18px">
                <a class="btn btn-primary" href="{{ route('dashboard.alerts') }}">Alert instellen</a>
                <a class="btn btn-outline-white" href="{{ route('lots.buy-now') }}">Direct kopen</a>
            </div>
            <div class="d-hero-trust">
                <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Geen opgeld</b>&nbsp;voor kopers</span>
                <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Kosten</b>&nbsp;vooraf zichtbaar</span>
                <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Rondkijken</b>&nbsp;zonder verificatie</span>
            </div>
        </x-slot:lead>
        @php
            // De zwevende kaarten tonen een echte kavel uit de lijst, met foto, stand en de waarde-indicatie van Atlas.
            $heroLot = $results->getCollection()->first(fn ($lot): bool => $lot->media->isNotEmpty() && $lot->auction !== null && ! $lot->auction->isClosed() && $lot->auction->ends_at->isFuture())
                ?? $results->getCollection()->first(fn ($lot): bool => $lot->media->isNotEmpty() && $lot->auction !== null);
            $heroLotOpen = $heroLot !== null && ! $heroLot->auction->isClosed() && $heroLot->auction->ends_at->isFuture();
            $heroEuro = fn (int $cents): string => '€ '.number_format(intdiv($cents, 100), 0, ',', '.');
        @endphp
        <x-slot:actions>
            <div class="sd-floats" aria-hidden="true">
                @if ($heroLot)
                    <div class="sd-fc p1">
                        <img class="sd-fc-img" src="{{ $heroLot->media->first()->path }}" alt="">
                        <span class="sd-fc-t" style="display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden">{{ $heroLot->title }}</span>
                        <div class="sd-fc-sb" style="margin-top:8px">
                            <div><span class="sd-fc-k">Huidige stand</span><span class="sd-fc-v" style="font-size:22px">{{ $heroEuro($heroLot->currentPriceCents()) }}</span></div>
                            @if ($heroLotOpen)<span class="sd-fc-pill is-live">Sluit {{ $heroLot->auction->ends_at->diffForHumans() }}</span>@endif
                        </div>
                    </div>
                    @if ($heroLot->mayShowValueComparison())
                        <div class="sd-fc p2 is-dark">
                            <span class="sd-fc-k">Waarde-indicatie van Atlas</span>
                            <span class="sd-fc-t" style="margin-top:6px;font-size:17px">{{ $heroEuro((int) $heroLot->value_min_cents) }} tot {{ $heroEuro((int) $heroLot->value_max_cents) }}</span>
                            <div class="sd-fc-bar" style="--w:{{ max(8, min(100, (int) round(100 * ($heroLot->currentPriceCents() - $heroLot->value_min_cents) / max(1, $heroLot->value_max_cents - $heroLot->value_min_cents)))) }}%"><i></i></div>
                            <span class="sd-fc-k" style="margin-top:8px">Opgeld voor kopers: € 0</span>
                        </div>
                    @endif
                @endif
                <div class="sd-fc p3">
                    <div class="sd-fc-row">
                        <img src="{{ asset('images/agents/ivy.jpg') }}" alt="" style="width:38px;height:38px;border-radius:12px;object-fit:cover">
                        <div><span class="sd-fc-k">Vraag het Ivy</span><span class="sd-fc-t">"Een koelcel onder de € 1.000"</span></div>
                    </div>
                </div>
            </div>
        </x-slot:actions>
    @else
        {{-- Direct kopen: dezelfde lijst, de verkoopvorm staat vast. --}}
        <x-slot:headline>Direct kopen. <span class="g">Geen biedstrijd.</span></x-slot:headline>
        <x-slot:lead>
            <p style="margin:0">{{ $pageIntro }}</p>
            <div class="page-actions" style="margin-top:18px">
                <a class="btn btn-primary" href="{{ route('lots.index') }}">Naar de veilingen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
                <a class="btn btn-outline-white" href="{{ route('dashboard.alerts') }}">Alert instellen</a>
            </div>
            <div class="d-hero-trust">
                <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Vaste prijs</b>&nbsp;vooraf bekend</span>
                <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Betalen</b>&nbsp;via het platform</span>
                <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Geen opgeld</b>&nbsp;voor kopers</span>
            </div>
        </x-slot:lead>
        <x-slot:actions>
            <div class="d-hero-table" aria-label="Zo werkt koop direct">
                <span class="title">Zo werkt koop direct</span>
                <div><span>Prijs</span><b>Vast</b></div>
                <div><span>Wachttijd</span><b>Geen</b></div>
                <div><span>Opgeld</span><b>€ 0</b></div>
                <div><span>Betalen</span><b>Binnen {{ (int) config('aucvy.orders.payment_deadline_hours') }} u</b></div>
            </div>
        </x-slot:actions>
    @endif

    @if ($categoryPage)
        {{-- De subcategorieën als chips, met het aantal zichtbare kavels. --}}
        <nav class="d-chips d-catchips" aria-label="Subcategorieën">
            <a @class(['d-chip', 'is-blue' => $categoryPage->is($categoryRoot)]) href="{{ route('lots.category', $categoryRoot) }}">Alles <span>{{ $categoryTotal }}</span></a>
            @foreach ($categoryRoot->children as $child)
                <a @class(['d-chip', 'is-blue' => $categoryPage->is($child)]) href="{{ route('lots.category', $child) }}">{{ $child->name }}@if ($categoryCounts->get($child->id)) <span>{{ $categoryCounts->get($child->id) }}</span>@endif</a>
            @endforeach
        </nav>
    @endif

    {{--
        Alles hierbinnen wisselt zonder harde reload (lots-index.js): links en
        formulieren blijven gewone GET's, fetch haalt dezelfde pagina op en
        alleen dit blok wordt vervangen.
    --}}
    <div id="lots-content">

    {{-- Zoeken ---------------------------------------------------------- --}}
    <form method="GET" action="{{ route('lots.index') }}" class="flex gap-2">
        @foreach ($filters->toQuery(['q' => null]) as $key => $value)
            @foreach ((array) $value as $item)
                <input type="hidden" name="{{ $key }}{{ is_array($value) ? '[]' : '' }}" value="{{ $item }}">
            @endforeach
        @endforeach

        <label class="flex-1">
            <span class="sr-only">Zoeken</span>
            <input type="search" name="q" value="{{ $filters->query }}"
                   placeholder="Waar ben je naar op zoek?"
                   class="w-full rounded-aj-sm border border-aj-border-strong bg-aj-surface px-4"
                   style="min-height: var(--spacing-cta)">
        </label>
        <x-ui.button type="submit">Zoeken</x-ui.button>
    </form>

    {{--
        De geïnterpreteerde zoekvraag als corrigeerbare lezing (hfst. 13.2).
        Correcties zijn links met aangepaste filters - nooit een nieuwe
        LLM-call. Zonder AI of zonder uitkomst: geen banner, geen blokkade.
    --}}
    @if ($filters->query)
        <div x-data="searchInterpret({{ \Illuminate\Support\Js::from($filters->query) }}, {{ config('aucvy.ai.enabled') ? 'true' : 'false' }})"
             x-show="reading" x-cloak
             class="mt-3 flex flex-wrap items-center gap-2 rounded-aj-sm border border-aj-border bg-aj-surface p-3 text-sm"
             aria-live="polite">
            <x-ui.agent-avatar agent="ivy" class="size-6 shrink-0" />
            <span x-text="reading?.output?.sentence"></span>

            {{-- Elke chip is een onderdeel van de lezing; het kruisje zoekt
                 mét de rest maar zonder dit onderdeel. --}}
            <template x-for="chip in chips" :key="chip.label">
                <a :href="applyUrl(chip.remove)"
                   class="inline-flex items-center gap-1 rounded-aj-sm border border-aj-border-strong px-2 py-1 text-xs font-bold"
                   :aria-label="'Zoek zonder ' + chip.label">
                    <span x-text="chip.label"></span>
                    <svg class="size-3 text-aj-muted" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                         stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                        <path d="m5 5 10 10M15 5 5 15"/>
                    </svg>
                </a>
            </template>

            <a x-show="chips.length" :href="applyUrl({})"
               class="btn btn-primary" style="height:36px;font-size:13px">Zo zoeken</a>
        </div>
    @endif

    {{--
        Snelfilters als horizontaal scrollende chips. Op mobiel vult een
        volledig filterblok anders het hele eerste scherm (hfst. 12).
    --}}
    <nav aria-label="Snelfilters" class="mt-4 -mx-4 overflow-x-auto px-4 sm:mx-0 sm:px-0">
        <ul class="flex gap-2">
            @foreach (LotFilters::quickOptions() as $option)
                @php $count = $facets['quick'][$option] ?? 0; @endphp
                <li class="shrink-0">
                    <a href="{{ route('lots.index', $filters->toQuery(['toon' => $option === LotFilters::QUICK_ALL ? null : $option])) }}"
                       @class([
                           'flex items-center gap-2 rounded-full px-4 text-sm font-semibold',
                           'bg-aj-navy text-white' => $filters->quick === $option,
                           'border border-aj-border-strong bg-aj-surface' => $filters->quick !== $option,
                           'opacity-40' => $count === 0 && $filters->quick !== $option,
                       ])
                       style="min-height: var(--spacing-cta)">
                        {{ __('lots.quick.'.$option) }}
                        <span class="tabular text-xs opacity-70">{{ $count }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="mt-6 lg:grid lg:grid-cols-[220px_1fr] lg:gap-8 lg:items-start">

        {{-- Filters: op desktop een kolom, op mobiel achter één knop -------- --}}
        <aside class="hidden lg:block">
            <h2 class="text-sm font-extrabold">{{ __('lots.filters.heading') }}</h2>
            <x-lot.filter-panel class="mt-3" :$filters :$facets :$categories />
        </aside>

        <div x-data="{ sheet: false }" class="lg:hidden">
            <button type="button" @click="sheet = true"
                    class="flex w-full items-center justify-center gap-2 rounded-aj-sm
                           border border-aj-border-strong bg-aj-surface text-sm font-semibold"
                    style="min-height: var(--spacing-cta)">
                {{ __('lots.filters.show') }}
                @if ($filters->activeCount() > 0)
                    <span class="tabular rounded-full bg-aj-blue px-2 py-0.5 text-xs text-white">
                        {{ $filters->activeCount() }}
                    </span>
                @endif
            </button>

            {{-- Bottom sheet met sluitgebaar én sluitknop (hfst. 10). --}}
            <div x-show="sheet" x-cloak class="fixed inset-0 z-50" role="dialog" aria-modal="true"
                 aria-label="{{ __('lots.filters.heading') }}"
                 @keydown.escape.window="sheet = false">
                <div class="absolute inset-0 bg-aj-navy/40" @click="sheet = false"></div>

                <div class="absolute inset-x-0 bottom-0 max-h-[85vh] overflow-y-auto rounded-t-aj-l bg-aj-surface p-5"
                     x-trap.noscroll="sheet"
                     style="padding-bottom: max(1.25rem, env(safe-area-inset-bottom))">
                    <div class="flex items-center justify-between">
                        <h2 class="font-extrabold">{{ __('lots.filters.heading') }}</h2>
                        <button type="button" @click="sheet = false"
                                class="rounded-aj-sm px-3 text-sm font-semibold"
                                style="min-height: var(--spacing-cta)">Sluiten</button>
                    </div>

                    <x-lot.filter-panel class="mt-4" :$filters :$facets :$categories />
                </div>
            </div>
        </div>

        {{-- Resultaten ------------------------------------------------------ --}}
        <div class="mt-6 lg:mt-0">
            <div class="flex flex-wrap items-center gap-3">
                <p class="text-sm text-aj-muted">
                    {{ trans_choice('lots.results.count', $results->total(), ['count' => $results->total()]) }}
                    @if ($filters->activeCount() > 0)
                        · {{ trans_choice('lots.filters.active', $filters->activeCount(), ['count' => $filters->activeCount()]) }}
                    @endif
                </p>

                <x-lots.alert-cta :filters="$filters" />

                <form method="GET" action="{{ route('lots.index') }}" class="ml-auto"
                      x-data @change="$el.requestSubmit()">
                    @foreach ($filters->toQuery(['sorteer' => null]) as $key => $value)
                        @foreach ((array) $value as $item)
                            <input type="hidden" name="{{ $key }}{{ is_array($value) ? '[]' : '' }}" value="{{ $item }}">
                        @endforeach
                    @endforeach

                    <label class="flex items-center gap-2 text-sm">
                        <span class="sr-only">{{ __('lots.sort.label') }}</span>
                        <select name="sorteer"
                                class="rounded-aj-sm border border-aj-border-strong bg-aj-surface px-3 text-sm"
                                style="min-height: var(--spacing-cta)">
                            @foreach (LotFilters::sortOptions() as $option)
                                {{-- Relevantie zonder zoekterm is betekenisloos. --}}
                                @continue($option === LotFilters::SORT_RELEVANCE && $filters->query === null)
                                <option value="{{ $option }}" @selected($filters->sort === $option)>
                                    {{ __('lots.sort.'.$option) }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                </form>
            </div>

            @if ($results->isEmpty())
                {{--
                    Nooit een doodlopende pagina: één concrete verbreding, plus
                    de mogelijkheid een alert te zetten. Dat laatste is geen
                    registratiemuur (hfst. 13.2).
                --}}
                <div class="mt-4 rounded-aj-s border border-aj-border-strong bg-aj-surface p-6">
                    <p class="font-semibold">{{ __('lots.empty.title') }}</p>

                    @if ($suggestion)
                        <p class="mt-2 text-sm text-aj-muted">
                            {{ __('lots.empty.suggestion', [
                                'filter' => $suggestion['label'],
                                'count' => $suggestion['count'],
                            ]) }}
                        </p>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <x-ui.button :href="route('lots.index', $suggestion['filters']->toQuery())">
                                {{ __('lots.empty.show_those', ['count' => $suggestion['count']]) }}
                            </x-ui.button>
                            <x-ui.button variant="secondary" :href="route('lots.index')">
                                {{ __('lots.filters.clear') }}
                            </x-ui.button>
                        </div>
                    @else
                        <p class="mt-2 text-sm text-aj-muted">{{ __('lots.empty.nothing') }}</p>
                    @endif

                    <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-aj-border pt-4">
                        <p class="text-sm text-aj-muted">Komt er iets nieuws dat hieraan voldoet? Dan hoor je het.</p>
                        <x-lots.alert-cta :filters="$filters" />
                    </div>
                </div>
            @else
                <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($results as $lot)
                        <x-lot.card :lot="$lot" />
                    @endforeach
                </div>

                <div class="mt-6">{{ $results->links() }}</div>
            @endif
        </div>
    </div>

    </div>

    @if ($categoryPage || isset($pageTitle))
        @if ($categoryPage)
            <div class="d-callout-info" style="margin-top:24px">
                <span class="mark" aria-hidden="true">i</span>
                <div>
                    <strong>Goed om te weten</strong>
                    Kijk naar de conditie en naar de zekerheid van de waarde-indicatie. Is die laag, dan raden we een bezichtiging aan. De kostenopbouw zie je vóórdat je biedt.
                </div>
            </div>
        @endif

        <x-marketing.cta text="Waarde-indicaties, de kosten vooraf en zien wat er hot is. Rondkijken en volgen kan zonder verificatie."
            primary="Ontdek de veilingen" :primary-url="route('lots.index')"
            secondary="Hoe bieden werkt" :secondary-url="route('how-it-works').'#kopen'">
            Slim bieden. <span class="g">Weten waar je aan toe bent.</span>
        </x-marketing.cta>
    @elseif (! isset($pageTitle))
        @php $facts = \App\Support\PlatformFacts::all(); @endphp
        {{-- De twee banden onder de lijst (ontwerp van november): de afspraken met een getal, en de weg naar verkopen. --}}
        <section class="d-facts-band" aria-label="Afspraken">
            <h2>Afspraken met <span class="g">een getal erachter.</span></h2>
            <div class="d-facts-grid">
                <div><b>€ 0</b><span>opgeld voor de koper, en gratis plaatsen voor jou</span></div>
                <div><b>{{ $facts['payment_deadline_hours'] }} u</b><span>om te betalen na de hamerslag</span></div>
                <div><b>{{ $facts['dispute_window_hours'] }} u</b><span>meldtermijn voor de koper na levering</span></div>
                <div><b>{{ $facts['seller_response_hours'] }} u</b><span>voor jouw reactie als er iets gemeld wordt</span></div>
            </div>
            <x-marketing.actions primary="Lees hoe zekerheid werkt" :primary-url="route('assurance')" secondary="Bekijk de prijzen" :secondary-url="route('pricing')" />
        </section>

        <section class="cta-band" aria-label="Verkopen">
            <canvas class="dots" x-data="dotField" aria-hidden="true"></canvas>
            <div class="cta-band-text">
                <h2>Wat staat er <span class="g">bij jou stil?</span></h2>
                <p>Begin met één foto. Een concept maken kan zonder account. Publiceren doe je met een geverifieerd zakelijk account.</p>
            </div>
            <div class="cta-band-actions">
                <a class="btn btn-primary" href="{{ route('sell') }}">Start met één foto</a>
                <a class="btn btn-outline-white" href="{{ route('how-it-works') }}">Hoe het werkt</a>
            </div>
        </section>
    @endif
</x-layouts.public>
