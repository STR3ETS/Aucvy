{{--
    De voettekst van de site, in de stijl van de home (ontwerp D, /brandbook):
    marine met stippen, een grote afsluitende zin met twee knoppen, het merk,
    vier linkkolommen en onderaan de juridische regel. Links zonder eigen
    pagina wijzen naar de dichtstbijzijnde bestaande route of sectie.
--}}
@php
    $columns = [
        'Ontdek' => [
            ['Live veilingen', route('lots.index')],
            ['Direct kopen', route('lots.buy-now')],
            ['Categorieën', route('categories.index')],
            ['Hoe bieden werkt', route('how-it-works').'#kopen'],
        ],
        'Verkopen' => [
            ['Zakelijk verkopen', route('business')],
            ['Kavel plaatsen', route('sell')],
            ['Verkooproute', route('selling.guide')],
            ['Prijzen', route('pricing')],
            ['Verificatie', route('verification.overview')],
        ],
        'Hulp' => [
            ['Zekerheid en geschillen', route('assurance')],
            ['Veelgestelde vragen', route('faq')],
            ['Blog', route('blog.index')],
            ['Contact', route('contact')],
        ],
        'Account' => auth()->check()
            ? [
                ['Dashboard', auth()->user()->is_staff ? url('/admin') : route('dashboard')],
                ['Instellingen', route('account.settings')],
            ]
            : [
                ['Inloggen', route('login')],
                ['Registreren', route('register')],
            ],
    ];
@endphp

<footer class="sd-foot">
    <svg class="sd-ribbon" aria-hidden="true" viewBox="0 0 1440 620" preserveAspectRatio="none"><path d="M-40 430 C 180 300, 330 250, 470 330 S 700 560, 900 470 S 1180 120, 1330 60 L 1500 40 L 1500 300 C 1380 330, 1280 420, 1120 520 S 760 700, 560 560 S 300 430, 60 600 L -40 640 Z"></path></svg>
    <div class="wrap sd-foot-in">
        <div class="sd-foot-cta">
            <h2>Word zelf veilingmeester.</h2>
            <div class="sd-btns">
                <a class="btn btn-white" href="{{ route('sell') }}">Kavel plaatsen <x-v4.icon name="arrow-right" :size="16" stroke="2.4" /></a>
                <a class="btn btn-outline-white" href="{{ route('lots.index') }}">Bekijk de veilingen</a>
            </div>
        </div>

        <div class="sd-foot-grid">
            <div class="sd-foot-brand">
                <a class="sd-fbrand" href="{{ route('home') }}" aria-label="Aucvy - home"><svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="M8.8 40.8 L24 10 L39.2 40.8" stroke="currentColor" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/><circle cx="24" cy="35.6" r="6.9" fill="currentColor"/></svg>Aucvy</a>
                <p>Het digitale veilingplatform voor bedrijfsgoederen. Zelf veilen, met hulp van Ivy, en voor kopers geen opgeld.</p>
                <ul>
                    <li>0% opgeld voor kopers</li>
                    <li>Zelf je veiling beheren</li>
                    <li>Betaling automatisch afgehandeld</li>
                </ul>
            </div>

            @foreach ($columns as $heading => $links)
                <nav aria-label="{{ $heading }}">
                    <h3>{{ $heading }}</h3>
                    @foreach ($links as [$text, $url])
                        <a href="{{ $url }}">{{ $text }}</a>
                    @endforeach
                </nav>
            @endforeach
        </div>

        <div class="sd-foot-bar">
            <span>© {{ now()->year }} Aucvy B.V.</span>
            <div>
                <a href="{{ route('legal.terms') }}">Voorwaarden</a>
                <a href="{{ route('legal.privacy') }}">Privacy</a>
                <a href="{{ route('legal.cookies') }}">Cookies</a>
            </div>
            <span>Gebouwd door <a href="https://eazyonline.nl" target="_blank" rel="noopener noreferrer" style="margin:0">Eazyonline</a></span>
        </div>
    </div>
</footer>
