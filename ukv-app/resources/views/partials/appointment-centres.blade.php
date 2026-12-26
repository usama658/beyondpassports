{{--
  Centre tabs + card grid for an appointment hub page.

  Takes $slug (destination slug) and renders from App\Support\SchengenCentres, which is the
  same source the Schengen seeders write to the database. Before this partial each hub page
  carried its own hardcoded copy of the addresses, hours and ratings, so a correction had to
  be made in as many places as there were pages, and the database held different values again.

  Markup is deliberately identical to what the three pages shipped by hand, because the CSS
  for .s2TabsM2 / .centregridN3 / .cardN3 is locked per page and keyed to this structure.

  Values are printed with {!! !!} where they legitimately contain markup: hours use &ndash;,
  notes use &pound; and the tick/warning glyphs, and one covers string uses &amp;. These are
  developer-authored constants in this repo, never user input.
--}}
@php($__centres = \App\Support\SchengenCentres::centres($slug))

@if (count($__centres))
<div class="s2TabsM2" id="s2TabsM2">
  @foreach ($__centres as $i => $c)
  <button class="tab{{ $i === 0 ? ' on' : '' }}{{ ($c['flag'] ?? null) === 'gotcha' ? ' gotcha' : '' }}" data-s2m2tab="{{ $i }}" type="button">{{ $c['city'] }}{!! ($c['flag'] ?? null) === 'gotcha' ? ' &#9888;' : '' !!}</button>
  @endforeach
</div>
{{-- The per-page rule is repeat(3), so any count other than three needs a modifier: four
     would overflow into a fourth column, two would leave a hole where the third sat. Both
     resolve to the same 2-up grid in ukv.css. Three centres get no class and stay as they
     were. --}}
@php($__cols = [2 => ' centregridN3--two', 4 => ' centregridN3--four'][count($__centres)] ?? '')
<div class="centregridN3{{ $__cols }}">
  @foreach ($__centres as $c)
  <div class="cardN3{{ ($c['flag'] ?? null) === 'gotcha' ? ' gotcha' : '' }}">
    <div class="cnrow"><p class="cn">{{ $c['city'] }}</p>@if ($c['rating'] !== null)<span class="rate"><span class="st">&#9733;</span> {{ $c['rating'] }} <small>({{ number_format((int) $c['reviews']) }})</small></span>@else<span class="rate none">No score</span>@endif</div>
    <p class="chrs">{!! $c['hours'] !!}</p>
    <p class="addr">{{ $c['address'] }}</p>
    <div class="covrowN3"><span class="ic">🗺</span><span class="txt"><b>{!! $c['coversLabel'] !!}</b><span>{!! $c['covers'] !!}</span></span></div>
    @if (! empty($c['note']))<p class="note">{!! $c['note'] !!}</p>@endif
  </div>
  @endforeach
</div>
@endif
