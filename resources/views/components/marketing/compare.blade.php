@php
    // Eerlijk vergeleken: per vraag wat elke route goed doet en wat niet. Ook Aucvy heeft een min.
    $questions = ['Hoe snel', 'Jouw werk', 'De prijs', 'Wat het waard is', 'Kopers en betaling'];

    // Per route: naam, waar hij bij past, en per vraag [plus of min, de tekst].
    $routes = [
        ['Opkoper', 'morgen leeg', false, [
            [true, 'Snel, alles in één keer'],
            [true, 'Weinig werk'],
            [false, 'Eén bod, van één partij'],
            [false, 'Je weet niet wat het waard is'],
            [true, 'Eén partij, één afspraak'],
        ]],
        ['Zelf adverteren', 'één of twee items', false, [
            [false, 'Zolang het duurt tot er een koper is'],
            [false, 'Per item foto, tekst en contact'],
            [true, 'Jij bepaalt de vraagprijs'],
            [false, 'Zelf uitzoeken'],
            [false, 'Betaling en kopers zelf regelen'],
        ]],
        ['Veilen via Aucvy', 'meerdere items of de hele zaak', true, [
            [false, 'Reken op een looptijd'],
            [true, 'Een paar foto\'s, Ivy doet de rest'],
            [true, 'De markt, of jouw vaste prijs'],
            [true, 'Waarde-indicatie met bron'],
            [true, 'Bieders doorlopen een verificatie, betaling via het platform'],
        ]],
    ];
@endphp

{{--
    De drie routes als één vergelijking, op de home en op de zakelijke pagina:
    de rijen zijn de vragen, de kolommen de routes, die van Aucvy uitgelicht.
    Met plussen en minnen, ook bij Aucvy zelf. Elke kolom is een eigen artikel
    met de vraag bij elk antwoord, zodat het op een telefoon (en voor een
    schermlezer) als drie losse kaarten leest; op een breed scherm lijnen de
    rijen uit via subgrid en staat de vraag één keer links.
--}}
<div class="d-cmp" style="--d-cmp-rows:{{ count($questions) }}">
    <div class="d-cmp-labels" aria-hidden="true">
        <span></span>
        @foreach ($questions as $question)
            <span>{{ $question }}</span>
        @endforeach
    </div>
    @foreach ($routes as [$name, $when, $ours, $answers])
        <article @class(['d-cmp-col', 'is-ours' => $ours])>
            <div class="d-cmp-head">
                @if ($ours)<span class="d-cmp-badge">Onze route</span>@endif
                <h3>{{ $name }}</h3>
                <p>Past bij: {{ $when }}</p>
            </div>
            @foreach ($answers as $index => [$plus, $answer])
                <div @class(['d-cmp-cell', 'is-min' => ! $plus])>
                    <span class="d-cmp-q">{{ $questions[$index] }}</span>
                    <i aria-hidden="true"><x-v4.icon :name="$plus ? 'check' : 'minus'" :size="12" stroke="3" /></i>
                    <span><span class="sr-only">{{ $plus ? 'Voordeel:' : 'Nadeel:' }}</span> {{ $answer }}</span>
                </div>
            @endforeach
        </article>
    @endforeach
</div>
<p class="d-cmp-note"><i aria-hidden="true"><x-v4.icon name="clock" :size="14" stroke="2.4" /></i><span><strong>Heb je morgen de sleutel nodig?</strong> Dan is een opkoper vaak het snelst. Vraag wel eerst een waarde-indicatie, dan weet je wat zijn bod betekent.</span></p>
