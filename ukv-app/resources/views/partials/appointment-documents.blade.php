{{--
  The Section 3 document deck, rendered SERVER SIDE.

  It used to be an empty <div class="trackHH6"> that JavaScript filled from a DOCS array,
  so nine items of real guidance were absent from the served HTML on every hub page. Same
  fault the step walkthrough had. The cards below reproduce what cardInner() emitted, markup
  for markup, so the deck's positioning and click-to-done JavaScript finds exactly what it
  expects; the only difference is that the content exists before any script runs.

  buildCardStack() no longer writes to this track. It still reads DOCS, which the page hands
  it from the same source as these cards, so the two cannot disagree.

  Expects $__a, the shared appointments asset base, already defined by the page.
--}}
@php($__docs = \App\Support\AppointmentDocuments::items($__a))
<div class="trackHH6" id="trackHH6">
  @foreach ($__docs as $__i => $__d)
  <div class="itemBase cardFF1" data-i="{{ $__i }}" data-cat="{{ $__d['cat'] }}"><img class="slide on" loading="lazy" decoding="async" src="{{ $__d['img'] }}" alt="{{ $__d['alt'] ?? '' }}"@if (! empty($__d['pos'])) style="object-position:{{ $__d['pos'] }}"@endif><div class="scrim"></div>@if (($__d['sample'] ?? true))<span class="placeholderTag">Real sample</span>@endif<span class="chk">✓</span><div class="body"><b>{{ $__d['st'] }}</b><span class="sd">{{ $__d['sd'] }}</span></div></div>
  @endforeach
</div>
