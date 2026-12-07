@use('App\Support\PlatformFacts')

@php $facts = PlatformFacts::all(); @endphp

{{--
    De afspraken in getallen als tijdlijn: vier kaarten aan één rail, van het
    bod tot een melding achteraf. Op de home en onder de veilingen. De
    termijnen komen uit dezelfde instellingen als de code die ze afdwingt.
--}}
<section class="d-home-facts d-bleed" aria-labelledby="facts-title">
    <div class="d-sec-head">
        <div>
            <span class="d-pill is-dark">Afspraken</span>
            <h2 id="facts-title">Afspraken met <span class="g">een getal erachter.</span></h2>
        </div>
        <p class="d-sec-lead">Van het eerste bod tot een melding achteraf: koper en verkoper weten vooraf wat er wanneer gebeurt.</p>
    </div>
    <ol class="d-facts-line">
        @foreach ([
            ['tag', 'Bij het bieden', '€ 0', 'opgeld voor de koper, en gratis plaatsen voor jou'],
            ['banknote', 'Na de hamerslag', $facts['payment_deadline_hours'].' u', 'om te betalen na de hamerslag'],
            ['truck', 'Na levering', $facts['dispute_window_hours'].' u', 'meldtermijn voor de koper na levering'],
            ['message-circle', 'Bij een melding', $facts['seller_response_hours'].' u', 'voor jouw reactie als er iets gemeld wordt'],
        ] as [$icon, $moment, $number, $text])
            <li>
                <span class="d-facts-node" aria-hidden="true"><x-v4.icon :name="$icon" :size="18" stroke="2.2" /></span>
                <span class="d-facts-when">{{ $moment }}</span>
                <b>{{ $number }}</b>
                <p>{{ $text }}</p>
            </li>
        @endforeach
    </ol>
    <div class="d-facts-actions">
        <a class="btn btn-primary" href="{{ route('assurance') }}">Lees hoe zekerheid werkt <x-v4.icon name="arrow-right" :size="15" stroke="2.4" /></a>
        <a class="btn btn-outline-white" href="{{ route('faq') }}">Veelgestelde vragen</a>
    </div>
</section>
