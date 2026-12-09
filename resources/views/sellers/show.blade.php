@use('App\Support\Money\Money')
@use('App\Support\PlatformFacts')

@php
    $verified = $company?->verified_at !== null || $seller->kyc_status->allowsBidding();
    $timezone = config('aucvy.display_timezone');
    $name = $company?->name ?? $seller->sellerName();
    $initials = collect(explode(' ', $name))
        ->filter()
        ->take(2)
        ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');
    $since = $seller->created_at->timezone($timezone)->isoFormat('MMMM YYYY');
    $reviewTotal = (int) $distribution->sum();
    $rating = $averageRating !== null ? number_format($averageRating, 1, ',', '') : null;
    $firstLot = $liveLots->first();
    $firstPhoto = $firstLot?->media->first()?->path;
    $facts = array_filter([
        $verified ? ($company?->verified_at !== null ? 'Geverifieerd bedrijf' : 'Geverifieerd') : null,
        $rating !== null ? $rating.'★' : null,
        'actief sinds '.$since,
        $region,
    ]);
@endphp

{{--
    Het verkopersprofiel in de stijl van de home: in de kop wie het is, met de
    cijfers als zwevende kaarten; het witte vel erover met wie de verkoper is,
    de cijfers en het lopende aanbod; daarna de reviews, de opbouw van de Trust
    Index als donkere band en de verkochte kavels op de grijze band. Alle
    cijfers zijn gemeten, geen contactgegevens, geen adres.
--}}
<x-layouts.public :title="$seller->sellerName()" eyebrow="Verkoper"
    :meta-title="$seller->sellerName().': verkoper op Aucvy'"
    :description="'Bekijk de kavels, veilingen en reviews van '.$seller->sellerName().' op Aucvy, het zakelijke veilingplatform.'">
    <x-slot:crumbs>
        <a href="{{ route('lots.index') }}">Veilingen</a> <span aria-hidden="true">/</span> <span>Verkopers</span>
    </x-slot:crumbs>
    <x-slot:lead>
        <p style="margin:0">{{ implode(' · ', $facts) }}</p>
        <div class="page-actions" style="margin-top:18px">
            <a class="btn btn-primary" href="#aanbod">Bekijk de kavels <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            <a class="btn btn-outline-white" href="#reviews">Lees de reviews</a>
        </div>
        <div class="d-hero-trust">
            @if ($verified)
                <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Geverifieerd</b>&nbsp;door Aucvy</span>
            @endif
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Reviews</b>&nbsp;alleen van kopers</span>
            <span><i aria-hidden="true"><x-v4.icon name="check" :size="10" stroke="3.4" /></i><b>Betaling</b>&nbsp;via Aucvy</span>
        </div>
    </x-slot:lead>
    <x-slot:actions>
        <div class="d-floats d-vp-floats" aria-hidden="true">
            <div class="d-fc p1">
                @if ($firstLot)
                    @if ($firstPhoto)
                        <img class="d-fc-img" src="{{ $firstPhoto }}" alt="">
                    @endif
                    <span class="d-fc-k is-clamp">{{ $firstLot->category?->name ?? 'Kavel' }}</span>
                    <div class="d-fc-sb" style="margin-top:2px">
                        <span class="d-fc-t is-clamp">{{ $firstLot->title }}</span>
                    </div>
                    <div style="margin-top:10px"><span class="d-fc-pill is-live">{{ $activeCount }} {{ $activeCount === 1 ? 'kavel' : 'kavels' }} live</span></div>
                @else
                    <div class="d-fc-row">
                        <span class="d-fc-ic"><x-v4.icon name="box" :size="18" stroke="2.2" /></span>
                        <div><span class="d-fc-t">{{ $soldCount }} verkocht</span><span class="d-fc-k">Nu geen lopende kavels</span></div>
                    </div>
                @endif
            </div>
            @if ($trust !== null)
                <div class="d-fc p2 is-dark">
                    <span class="d-fc-k">Trust Index</span>
                    <span class="d-fc-v" style="margin-top:4px">{{ $trust['score'] }}</span>
                    <div class="d-fc-bar" style="--w:{{ (int) $trust['score'] }}%"><i></i></div>
                    <span class="d-fc-k" style="margin-top:10px">uit {{ $trust['transactions'] }} afgeronde transacties</span>
                </div>
            @else
                <div class="d-fc p2 is-dark">
                    <span class="d-fc-k">Afgeronde verkopen</span>
                    <span class="d-fc-v" style="margin-top:4px">{{ $completedSales }}</span>
                    <span class="d-fc-k" style="margin-top:8px">betaald en geleverd</span>
                </div>
            @endif
            <div class="d-fc p3">
                <div class="d-fc-row">
                    <span class="d-fc-ic is-ok"><x-v4.icon name="star" :size="18" stroke="2.2" /></span>
                    <div>
                        @if ($rating !== null)
                            <span class="d-fc-t">{{ $rating }} gemiddeld</span>
                            <span class="d-fc-k">{{ $reviewTotal }} {{ $reviewTotal === 1 ? 'review' : 'reviews' }} van kopers</span>
                        @else
                            <span class="d-fc-t">Nog geen reviews</span>
                            <span class="d-fc-k">Alleen kopers kunnen beoordelen</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </x-slot:actions>

    {{-- Het witte vel over de kop: wie de verkoper is, de cijfers en wat er nu loopt. --}}
    <section class="d-lots-sheet d-vp-sheet" aria-labelledby="over-title">
        @if ($company?->cover_path)
            <img class="d-vp-cover" src="{{ $company->cover_path }}" alt="">
        @endif

        <div class="d-vp-about" id="over">
            @if ($company?->logo_path)
                <img class="d-vp-logo" src="{{ $company->logo_path }}" alt="">
            @else
                <span class="d-vp-logo is-mark" aria-hidden="true">{{ $initials }}</span>
            @endif
            <div class="d-vp-about-text">
                <h2 id="over-title">Over {{ $name }}</h2>
                @if ($company?->description)
                    <p>{{ $company->description }}</p>
                @else
                    <p class="is-muted">Deze verkoper heeft nog geen omschrijving toegevoegd.</p>
                @endif
            </div>
            @if ($company?->verified_at !== null)
                <div class="d-vp-checked">
                    <span>Gecontroleerd vóórdat een kavel live kan</span>
                    <ul>
                        @foreach (['KVK-inschrijving', 'Identiteit van de bevoegde persoon', 'Zakelijke rekening'] as $check)
                            <li><x-v4.icon name="check" :size="13" stroke="3" /> {{ $check }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- De cijfers, elk met zijn definitie erbij. --}}
        <dl class="d-vp-stats">
            @if ($trust !== null)
                <a href="#trust">
                    <dt>Trust Index</dt>
                    <dd><b>{{ $trust['score'] }}</b><span>op basis van transacties, documenten en levering</span></dd>
                </a>
            @endif
            <a href="#aanbod">
                <dt>Actieve kavels</dt>
                <dd><b>{{ $activeCount }}</b><span>nu te zien en te bieden</span></dd>
            </a>
            <div>
                <dt>Afgeronde verkopen</dt>
                <dd><b>{{ $completedSales }}</b><span>betaald, geleverd en zonder open geschil afgesloten</span></dd>
            </div>
            <a href="#verkocht">
                <dt>Verkochte kavels</dt>
                <dd><b>{{ $soldCount }}</b><span>kavels met een koper, ook als de levering nog loopt</span></dd>
            </a>
            <div>
                <dt>Geschillen</dt>
                <dd><b>{{ $disputeCount }}</b><span>meldingen door kopers, gegrond of niet</span></dd>
            </div>
        </dl>

        <div class="d-home-head d-vp-head" id="aanbod">
            <h2 id="aanbod-title">Kavels van deze verkoper</h2>
            <a class="more" href="{{ route('lots.index') }}">Alle veilingen <x-v4.icon name="arrow-right" :size="14" stroke="2.4" /></a>
        </div>
        @if ($liveLots->isNotEmpty())
            <div class="d-lots-grid">
                @foreach ($liveLots as $lot)
                    <x-lot.card :lot="$lot" />
                @endforeach
            </div>
        @else
            <div class="d-cats-alert d-vp-empty">
                <span class="d-cats-alert-ic" aria-hidden="true"><x-v4.icon name="bell" :size="20" stroke="2.2" /></span>
                <div>
                    <strong>Deze verkoper heeft op dit moment geen lopende kavels.</strong>
                    <span>Stel een alert in. Komt er iets nieuws in jouw categorie, dan hoor je het.</span>
                </div>
                <a class="btn btn-white" href="{{ route('dashboard.alerts') }}">Alert instellen <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
            </div>
        @endif
    </section>

    {{-- De verdeling over álle sterren, ook waar nul staat (13.6), met de reviews ernaast. --}}
    <section class="d-sec d-vp-reviews" id="reviews" aria-labelledby="reviews-title">
        <div class="d-sec-head">
            <div>
                <span class="d-pill">Reviews</span>
                <h2 id="reviews-title">
                    @if ($rating !== null)
                        {{ $rating }} uit {{ $reviewTotal }} {{ $reviewTotal === 1 ? 'review.' : 'reviews.' }} <span class="soft">Ook de kritische.</span>
                    @else
                        Nog geen reviews. <span class="soft">Die komen na de eerste verkoop.</span>
                    @endif
                </h2>
            </div>
            <p class="d-sec-lead">Koper en verkoper beoordelen elkaar na de transactie. Ook kritische reviews blijven staan.</p>
        </div>

        @if (session('status'))
            <p class="d-soft is-ok" style="margin:24px 0 0">{{ session('status') }}</p>
        @endif

        <div class="d-vp-reviews-grid">
            <aside class="d-vp-score">
                @if ($reviews->isEmpty())
                    <strong class="d-vp-score-big">0</strong>
                    <p>Nog geen beoordelingen.</p>
                @else
                    @php $peak = max(1, $distribution->max()); @endphp
                    <strong class="d-vp-score-big">{{ $rating }}<small>/ 5</small></strong>
                    <p>Gemiddeld {{ $rating }} op basis van afgeronde verkopen</p>
                    <dl class="d-starbars" aria-label="Beoordelingen, alle sterren">
                        @foreach ($distribution as $stars => $count)
                            <div>
                                <dt>{{ $stars }}★</dt>
                                <span class="bar" aria-hidden="true"><i style="width:{{ intdiv($count * 100, $peak) }}%"></i></span>
                                <dd>{{ $count }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
                <p class="d-hint">
                    Alleen kopers die de kavel afnamen kunnen beoordelen. De verkoper kan reageren, maar niets verwijderen.
                    Een medewerker haalt een review alleen offline bij scheldwoorden, discriminatie, politiek, persoonsgegevens of als hij niet over de aankoop gaat.
                </p>
            </aside>

            @if ($reviews->isNotEmpty())
                <ul class="d-vp-reviewlist">
                    @foreach ($reviews as $review)
                        <li>
                            <p class="head">
                                <span class="stars" aria-label="{{ $review->rating }} van 5 sterren">{{ $review->rating }}★</span>
                                <span>{{ $review->reviewer->publicName() }} · {{ $review->published_at->timezone($timezone)->isoFormat('D MMMM YYYY') }}</span>
                            </p>
                            @if ($review->body)
                                <p class="body">"{{ $review->body }}"</p>
                            @endif
                            @if ($review->seller_reply)
                                <p class="reply">Reactie verkoper: "{{ $review->seller_reply }}"</p>
                            @elseif (auth()->id() === $seller->id)
                                <form method="POST" action="{{ route('reviews.reply', $review) }}">
                                    @csrf
                                    <input type="text" name="reply" required maxlength="2000" placeholder="Reageer op deze beoordeling" aria-label="Reactie op review" class="d-input">
                                    <button type="submit" class="d-btn d-btn-secondary">Reageren</button>
                                </form>
                            @endif
                            @auth
                                @if (auth()->id() !== $review->reviewer_id)
                                    <details>
                                        <summary>Review melden</summary>
                                        <form method="POST" action="{{ route('reviews.report', $review) }}">
                                            @csrf
                                            <label class="sr-only" for="reden-{{ $review->id }}">Reden</label>
                                            <select id="reden-{{ $review->id }}" name="reason" required class="d-input">
                                                @foreach (\App\Reviews\ReviewReason::reportable() as $reason)
                                                    <option value="{{ $reason->value }}">{{ ucfirst($reason->label()) }}</option>
                                                @endforeach
                                            </select>
                                            <input type="text" name="note" maxlength="1000" placeholder="Toelichting (optioneel)" aria-label="Toelichting" class="d-input">
                                            <button type="submit" class="d-btn d-btn-secondary">Melden</button>
                                        </form>
                                    </details>
                                @endif
                            @endauth
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    {{--
        De Trust Index: één cijfer, met de opbouw er transparant naast. Onder de
        drempel staat hier níéts; weinig data is geen onbetrouwbaarheid.
    --}}
    @if ($trust !== null)
        <section class="d-home-facts d-bleed d-vp-trust" id="trust" aria-labelledby="trust-title">
            <div class="d-sec-head">
                <div>
                    <span class="d-pill is-dark">Trust Index</span>
                    <h2 id="trust-title">{{ $trust['score'] }} van 100. <span class="g">Zo is het opgebouwd.</span></h2>
                </div>
                <p class="d-sec-lead">Berekend uit {{ $trust['transactions'] }} afgeronde transacties. Een hoge score is geen garantie; de staat van een individueel object beoordeelt Ivy per kavel.</p>
            </div>
            <dl class="d-vp-factors">
                @foreach ($trust['factors'] as $factor)
                    <div>
                        <dt>{{ $factor['label'] }}</dt>
                        <dd>
                            <b>{{ $factor['score'] }}</b>
                            <span class="weight">weegt {{ $factor['weight'] }}%</span>
                            <span class="bar" aria-hidden="true"><i style="width:{{ $factor['score'] }}%"></i></span>
                            <span class="what">{{ $factor['measures'] }}</span>
                        </dd>
                    </div>
                @endforeach
            </dl>
            <p class="d-vp-trust-note">
                Afgeronde transacties, documentkwaliteit, levering en geschilhistorie bouwen de score op. Pas vanaf {{ (int) config('aucvy.trust.minimum_transactions') }} afgeronde transacties tonen we een cijfer.
                Reactietijd op vragen meten we nog niet; die factor telt bewust niet mee.
            </p>
        </section>
    @endif

    {{-- Verkochte kavels (masterbriefing 4.1): filterbaar op categorie, nieuwste
         eerst. Of de gerealiseerde prijs erbij staat volgt het beleid uit PlatformFacts. --}}
    @if ($soldCount > 0)
        <section class="d-sec d-band-grey d-bleed d-vp-sold" id="verkocht" aria-labelledby="verkocht-title">
            <div class="d-sec-head">
                <div>
                    <span class="d-pill">Verkochte kavels</span>
                    <h2 id="verkocht-title">{{ $soldCount }} {{ $soldCount === 1 ? 'kavel' : 'kavels' }} verkocht. <span class="soft">Aan andere bedrijven.</span></h2>
                </div>
                <p class="d-sec-lead">{{ PlatformFacts::publicSoldPrices() ? 'Gerealiseerde prijzen zijn openbaar, zoals de biedgeschiedenis op elke kavel.' : 'Gerealiseerde prijzen zijn niet openbaar.' }}</p>
            </div>

            <nav class="d-lots-quick d-vp-quick" aria-label="Filter op categorie">
                <ul>
                    <li><a href="{{ route('sellers.show', $seller) }}#verkocht" @class(['is-on' => $soldCategory === null])>Alle</a></li>
                    @foreach ($soldCategories as $category)
                        <li><a href="{{ route('sellers.show', [$seller, 'categorie' => $category->slug]) }}#verkocht" @class(['is-on' => $soldCategory === $category->slug])>{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </nav>

            @if ($soldLots->isEmpty())
                <p class="d-lots-empty">Geen verkochte kavels in deze categorie.</p>
            @else
                <ul class="d-vp-soldgrid">
                    @foreach ($soldLots as $lot)
                        <li>
                            <a href="{{ route('lots.show', $lot) }}">
                                <span class="pic">
                                    @if ($lot->media->isNotEmpty())
                                        <img src="{{ $lot->media->first()->path }}" alt="" loading="lazy">
                                    @else
                                        <x-v4.icon name="box" :size="28" stroke="1.8" />
                                    @endif
                                    <em>Verkocht</em>
                                </span>
                                <span class="text">
                                    <span class="cat">{{ $lot->category?->name ?? 'Kavel' }}</span>
                                    <strong>{{ $lot->title }}</strong>
                                    <span>{{ PlatformFacts::publicSoldPrices() && $lot->relationLoaded('order') && $lot->order ? 'Voor '.Money::format($lot->order->hammer_cents) : 'Verkocht' }}{{ $lot->auction?->closed_at ? ' · '.$lot->auction->closed_at->timezone($timezone)->isoFormat('D MMMM YYYY') : '' }}</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
            <div class="d-lots-pages">{{ $soldLots->links() }}</div>
        </section>
    @endif

    <x-marketing.cta text="Waarde-indicaties, de kosten vooraf en zien wat er hot is. Rondkijken en volgen kan zonder verificatie."
        primary="Ontdek de veilingen" :primary-url="route('lots.index')"
        secondary="Hoe bieden werkt" :secondary-url="route('how-it-works').'#kopen'">
        Slim bieden. <span class="g">Weten waar je aan toe bent.</span>
    </x-marketing.cta>
</x-layouts.public>
