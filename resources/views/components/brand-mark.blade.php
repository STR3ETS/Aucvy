@props(['size' => null])

{{--
    Het beeldmerk van Aucvy zoals op de home: de A tekent zich, de stip valt
    erin, en met data-brand-hammer op de link slaat hij af en toe als een
    veilinghamer (x-brand-script). De animatie staat in site-d.css.
--}}
<svg class="mark mk" viewBox="0 0 48 48" fill="none" aria-hidden="true"@if ($size) width="{{ $size }}" height="{{ $size }}"@endif><g class="gv"><path class="l1" d="M8.8 40.8 L24 10" stroke="currentColor" stroke-width="10" stroke-linecap="round"/><path class="l2" d="M24 10 L39.2 40.8" stroke="currentColor" stroke-width="10" stroke-linecap="round"/></g><circle class="dt" cx="24" cy="35.6" r="6.9" fill="currentColor"/></svg>
