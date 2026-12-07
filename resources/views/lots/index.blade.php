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
            <x-marketing.lot-floats :lots="$results->getCollection()" :category="$categoryPage" />
        </x-slot:actions>
    @elseif (! isset($pageTitle))
        {{-- De kop van november: één gradientwoord, twee knoppen, drie beloftes en zwevende kaarten met een echte kavel. --}}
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
        <x-slot:actions>
            <x-marketing.lot-floats :lots="$results->getCollection()" />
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
            <x-marketing.lot-floats :lots="$results->getCollection()" buy-now />
        </x-slot:actions>
    @endif

    {{-- Het witte vel over de kop, zoals op de home: zoeken, snelfilters, filters en de kavels. --}}
    <div class="d-lots-sheet">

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
    <form method="GET" action="{{ route('lots.index') }}" class="d-lots-search" role="search">
        @foreach ($filters->toQuery(['q' => null]) as $key => $value)
            @foreach ((array) $value as $item)
                <input type="hidden" name="{{ $key }}{{ is_array($value) ? '[]' : '' }}" value="{{ $item }}">
            @endforeach
        @endforeach

        <label>
            <x-v4.icon name="search" :size="20" stroke="2.2" />
            <span class="sr-only">Zoeken</span>
            <input type="search" name="q" value="{{ $filters->query }}" placeholder="Waar ben je naar op zoek?">
        </label>
        <button type="submit" class="btn btn-primary">Zoeken</button>
    </form>

    {{--
        De geïnterpreteerde zoekvraag als corrigeerbare lezing (hfst. 13.2).
        Correcties zijn links met aangepaste filters - nooit een nieuwe
        LLM-call. Zonder AI of zonder uitkomst: geen banner, geen blokkade.
    --}}
    @if ($filters->query)
        <div x-data="searchInterpret({{ \Illuminate\Support\Js::from($filters->query) }}, {{ config('aucvy.ai.enabled') ? 'true' : 'false' }})"
             x-show="reading" x-cloak
             class="d-lots-read"
             aria-live="polite">
            <x-ui.agent-avatar agent="ivy" class="size-6 shrink-0" />
            <span x-text="reading?.output?.sentence"></span>

            {{-- Elke chip is een onderdeel van de lezing; het kruisje zoekt
                 mét de rest maar zonder dit onderdeel. --}}
            <template x-for="chip in chips" :key="chip.label">
                <a :href="applyUrl(chip.remove)"
                   class="d-lots-read-chip"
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
    <nav aria-label="Snelfilters" class="d-lots-quick">
        <ul>
            @foreach (LotFilters::quickOptions() as $option)
                @php $count = $facets['quick'][$option] ?? 0; @endphp
                <li>
                    <a href="{{ route('lots.index', $filters->toQuery(['toon' => $option === LotFilters::QUICK_ALL ? null : $option])) }}"
                       @class([
                           'is-on' => $filters->quick === $option,
                           'is-empty' => $count === 0 && $filters->quick !== $option,
                       ])
                       @if ($filters->quick === $option) aria-current="true" @endif>
                        {{ __('lots.quick.'.$option) }}
                        <span>{{ $count }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="d-lots-layout">

        {{-- Filters: op desktop een kolom, op mobiel achter één knop -------- --}}
        <aside class="d-lots-filters hidden lg:block">
            <h2>{{ __('lots.filters.heading') }}</h2>
            <x-lot.filter-panel class="mt-4" :$filters :$facets :$categories />
        </aside>

        <div x-data="{ sheet: false }" class="lg:hidden">
            <button type="button" @click="sheet = true" class="d-lots-filterbtn">
                <x-v4.icon name="settings" :size="16" stroke="2.2" />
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

                <div class="d-lots-filtersheet absolute inset-x-0 bottom-0 max-h-[85vh] overflow-y-auto bg-aj-surface p-5"
                     x-trap.noscroll="sheet"
                     style="padding-bottom: max(1.25rem, env(safe-area-inset-bottom))">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-extrabold">{{ __('lots.filters.heading') }}</h2>
                        <button type="button" @click="sheet = false" class="d-lots-close" aria-label="Sluiten">
                            <x-v4.icon name="x" :size="20" stroke="2.2" />
                        </button>
                    </div>

                    <x-lot.filter-panel class="mt-4" :$filters :$facets :$categories />
                </div>
            </div>
        </div>

        {{-- Resultaten ------------------------------------------------------ --}}
        <div class="d-lots-results">
            <div class="d-lots-bar">
                <p>
                    <b>{{ trans_choice('lots.results.count', $results->total(), ['count' => $results->total()]) }}</b>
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

                    <label>
                        <span class="sr-only">{{ __('lots.sort.label') }}</span>
                        <select name="sorteer" class="d-lots-select">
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
                <div class="d-lots-empty">
                    <p class="text-lg font-extrabold">{{ __('lots.empty.title') }}</p>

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
                <div class="d-lots-grid">
                    @foreach ($results as $lot)
                        <x-lot.card :lot="$lot" />
                    @endforeach
                </div>

                <div class="d-lots-pages">{{ $results->links() }}</div>
            @endif
        </div>
    </div>

    </div>

    </div>

    @if ($categoryPage || isset($pageTitle))
        @if ($categoryPage)
            <div class="d-callout-info" style="margin-top:28px">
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
        {{-- De twee banden onder de lijst, dezelfde als op de home: de afspraken als tijdlijn en de weg naar verkopen. --}}
        <x-marketing.facts />
        <x-marketing.cta />
    @endif
</x-layouts.public>
