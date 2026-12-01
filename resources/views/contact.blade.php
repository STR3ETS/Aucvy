<x-layouts.public title="Contact" eyebrow="Hulp"
    description="Vragen over een kavel, een bod of verkopen op Aucvy? Stel ze per mail; je krijgt meestal binnen één werkdag antwoord."
    intro="Je krijgt per mail antwoord, meestal binnen één werkdag.">
    <x-slot:headline>Stel je vraag. <span class="g">Een mens leest mee.</span></x-slot:headline>
    <x-slot:actions>
        {{-- Zwevende kaarten: een bericht, het antwoord van een mens en de route voor een levering. Ter illustratie. --}}
        <div class="d-floats" aria-hidden="true">
            <div class="d-fc p1">
                <div class="d-fc-sb"><span class="d-fc-k">Je bericht</span><span class="d-fc-pill">Verstuurd</span></div>
                <span class="d-fc-t" style="margin-top:6px">Vraag over de ophaaldag</span>
                <span class="d-fc-k" style="margin-top:6px">Kan ik de kavel ook op zaterdag ophalen?</span>
            </div>
            <div class="d-fc p2 is-dark">
                <div class="d-fc-row">
                    <span class="d-fc-ic is-deep"><x-v4.icon name="users" :size="18" stroke="2.2" /></span>
                    <div><span class="d-fc-k">Antwoord</span><span class="d-fc-t">Van een mens</span></div>
                </div>
                <span class="d-fc-k" style="margin-top:10px">Meestal binnen één werkdag, per mail.</span>
            </div>
            <div class="d-fc p3">
                <div class="d-fc-row">
                    <span class="d-fc-ic d-fc-pop"><x-v4.icon name="truck" :size="18" stroke="2.2" /></span>
                    <div><span class="d-fc-t">Iets mis met een levering?</span><span class="d-fc-k">Meld het bij de bestelling, dan lopen de termijnen.</span></div>
                </div>
            </div>
        </div>
    </x-slot:actions>

    @if (session('status'))
        <p class="d-soft is-ok" style="margin:0 0 18px">{{ session('status') }}</p>
    @endif

    <div class="d-site-two">
        <form method="POST" action="{{ route('contact.store') }}" class="d-site-form">
            @csrf

            @if ($errors->any())
                <div role="alert" class="d-soft is-err" style="margin:0">{{ $errors->first() }}</div>
            @endif

            <label class="d-field">Naam
                <input type="text" name="name" value="{{ old('name', $user?->name) }}" required maxlength="120" autocomplete="name" class="d-input">
            </label>
            <label class="d-field">E-mailadres
                <input type="email" name="email" value="{{ old('email', $user?->email) }}" required maxlength="190" autocomplete="email" class="d-input">
            </label>
            <label class="d-field">Onderwerp
                <input type="text" name="subject" value="{{ old('subject') }}" required minlength="3" maxlength="150" class="d-input">
            </label>

            @if ($orders->isNotEmpty())
                <label class="d-field">Gaat het om een bestelling?
                    <select name="order_number" class="d-input">
                        <option value="">Nee, iets anders</option>
                        @foreach ($orders as $order)
                            <option value="{{ $order->order_number }}" @selected(old('order_number') === $order->order_number)>{{ $order->order_number }} · {{ $order->lot?->title }}</option>
                        @endforeach
                    </select>
                    <span class="d-hint">Een probleem met een levering meld je bij de bestelling zelf; daar lopen de termijnen.</span>
                </label>
            @else
                <label class="d-field">Bestelnummer (optioneel)
                    <input type="text" name="order_number" value="{{ old('order_number') }}" maxlength="32" placeholder="AUC-000123" class="d-input tabular">
                </label>
            @endif

            <label class="d-field">Je bericht
                <textarea name="message" rows="5" required minlength="20" maxlength="5000" class="d-textarea" style="margin-top:6px">{{ old('message') }}</textarea>
            </label>

            {{-- Honingpot tegen bots: onzichtbaar voor mensen. --}}
            <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

            <button type="submit" class="d-btn d-btn-wide d-btn-sq" style="min-height:52px">Versturen</button>
        </form>

        <aside class="d-stack">
            <div class="d-callout-warn">
                <span class="mark" aria-hidden="true">!</span>
                <div class="text">
                    <strong>Probleem met een levering?</strong>
                    <span>Meld dat bij de bestelling via Probleem melden. Dan staat de uitbetaling stil en lopen de termijnen; een mail doet dat niet.</span>
                </div>
            </div>
            @auth
                <div><a class="d-btn d-btn-secondary d-btn-sq" href="{{ route('orders.index') }}">Naar je bestellingen</a></div>
            @endauth

            <div>
                <h2 class="d-site-h2">Eerst even kijken?</h2>
                <p class="d-sub" style="font-size:15px">Misschien staat het antwoord er al.</p>
            </div>
            <nav class="d-linklist" aria-label="Meer hulp">
                <a href="{{ route('faq') }}"><span>Veelgestelde vragen</span><x-v4.icon name="arrow-right" :size="16" stroke="2.2" /></a>
                <a href="{{ route('assurance') }}"><span>Zekerheid en de geschilroute</span><x-v4.icon name="arrow-right" :size="16" stroke="2.2" /></a>
                <a href="{{ route('how-it-works') }}"><span>Hoe het werkt</span><x-v4.icon name="arrow-right" :size="16" stroke="2.2" /></a>
            </nav>
        </aside>
    </div>
</x-layouts.public>
