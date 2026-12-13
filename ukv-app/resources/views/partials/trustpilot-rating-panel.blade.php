{{--
  Trustpilot rating summary panel — score + stars + review count + freshness +
  a clickable, multi-select star-breakdown filter, official TrustBox "Review
  Collector" embed, and a "Write a review" button.

  Real, manually-synced figures from config('ukv.trustpilot') — rating /
  reviews_count / recent_12mo / rating_breakdown. Never invented; update those
  config values by hand whenever the live Trustpilot profile changes.

  Kept visually distinct from the hand-paraphrased anonymised testimonial quotes
  below it on the page: this panel is the real third-party-verified aggregate,
  the quotes are curated marketing copy — the two must never be conflated, and
  this panel is never wrapped in Review/AggregateRating schema (Google's
  self-serving-reviews policy makes that ineligible for rich results anyway —
  see ReviewController's own doc comment).

  The star rows double as a filter control: clicking a non-zero row toggles it
  into partials.testimonials' review-row filter (multi-select, AND-combined
  with the case-type/destination filters). Rows at 0% are inert (no reviews
  would ever match). The wiring script lives in partials.testimonials so it can
  reach both this panel's bars and the review rows in one place.
--}}
@php
    $tp = config('ukv.trustpilot');
    $tprRating = (float) ($tp['rating'] ?? 0);
    $tprCount  = (int) ($tp['reviews_count'] ?? 0);
    $tprRecent = $tp['recent_12mo'] ?? null;
    $tprBreakdown = $tp['rating_breakdown'] ?? [];
    $tprReviewUrl = config('ukv.social.trustpilot') ?: 'https://www.trustpilot.com/review/'.($tp['domain'] ?? 'beyondpassports.co.uk');
    $tprWriteUrl = $tprReviewUrl.(str_contains($tprReviewUrl, '?') ? '&' : '?').'utm_source=beyondpassports&utm_medium=website&utm_campaign=reviews_page';
    $tprFilled = $tprRating > 0 ? max(0, min(5, (int) round($tprRating))) : 0;
    $tprStarPath = 'M12 2l3 6.5 7 .8-5 4.7 1.4 7L12 18l-6.4 3 1.4-7-5-4.7 7-.8z';
@endphp
@if ($tprRating > 0 && $tprCount > 0)
<div class="tprp-panel" id="tprPanel">
  <div class="tprp-row">
    <span class="tprp-score">{{ number_format($tprRating, 1) }}</span>
    <span class="tprp-mid">
      <span class="tprp-stars" aria-hidden="true">
        @for ($s = 1; $s <= 5; $s++)<i class="{{ $s <= $tprFilled ? 'on' : '' }}"><svg viewBox="0 0 24 24"><path d="{{ $tprStarPath }}"/></svg></i>@endfor
      </span>
      <span class="tprp-n">All reviews ({{ $tprCount }})</span>
    </span>
  </div>
  @if ($tprRecent)<p class="tprp-fresh">{{ $tprRecent }} reviews in the last 12 months</p>@endif
  @if (!empty($tprBreakdown))
    <div class="tprp-bars" id="tprBars">
      @foreach ([5,4,3,2,1] as $star)
        @php $pct = (int) ($tprBreakdown[$star] ?? 0); @endphp
        <div class="tprp-bar{{ $pct === 0 ? ' disabled' : '' }}" data-star="{{ $star }}">
          <span class="chk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>
          <span class="lab">{{ $star }}-star</span>
          <span class="track"><i style="width:{{ $pct }}%"></i></span>
          <span class="pct">{{ $pct }}%</span>
        </div>
      @endforeach
    </div>
  @endif
  <div class="tprp-write-wrap">
    <div class="trustpilot-widget" data-locale="en-GB"
         data-template-id="{{ config('ukv.trustpilot.template_id') }}"
         data-businessunit-id="{{ config('ukv.trustpilot.business_unit_id') }}"
         data-style-height="52px" data-style-width="100%">
      <a href="{{ $tprWriteUrl }}" target="_blank" rel="noopener">Trustpilot</a>
    </div>
    <a class="tprp-write" id="tprWriteBtn" href="{{ $tprWriteUrl }}" target="_blank" rel="noopener">
      <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>Write a review
    </a>
  </div>
</div>
@once
@push('head')
<style>
  .tprp-panel{--tp:#00b67a}
  .tprp-row{display:flex;align-items:center;gap:10px}
  .tprp-score{font:800 40px/1 var(--display,-apple-system,Arial,sans-serif);color:#fff;letter-spacing:-.02em}
  .tprp-mid{display:flex;flex-direction:column;gap:4px}
  .tprp-stars{display:flex;gap:2px}
  .tprp-stars i{width:14px;height:14px;background:rgba(255,255,255,.14);display:flex;align-items:center;justify-content:center;border-radius:2px}
  .tprp-stars i.on{background:var(--tp)}
  .tprp-stars i svg{width:9px;height:9px;fill:#fff;stroke:none}
  .tprp-n{font:600 11.5px var(--sans,-apple-system,Arial,sans-serif);color:rgba(255,255,255,.55)}
  .tprp-fresh{font:600 10.5px var(--sans,-apple-system,Arial,sans-serif);color:rgba(255,255,255,.4);margin:10px 0 0}
  .tprp-bars{display:flex;flex-direction:column;gap:5px;margin-top:14px}
  .tprp-bar{display:flex;align-items:center;gap:8px;font:600 10.5px var(--sans,-apple-system,Arial,sans-serif);color:rgba(255,255,255,.5);cursor:pointer;border-radius:7px;padding:3px 5px;margin:0 -5px;transition:background .15s}
  .tprp-bar:hover{background:rgba(255,255,255,.06)}
  .tprp-bar.disabled{cursor:default;pointer-events:none;opacity:.4}
  .tprp-bar.on{background:rgba(0,182,122,.18)}
  .tprp-bar.on .lab,.tprp-bar.on .pct{color:#fff;font-weight:700}
  .tprp-bar .chk{width:13px;height:13px;border-radius:3px;border:1.5px solid rgba(255,255,255,.28);flex:none;display:flex;align-items:center;justify-content:center;transition:all .15s}
  .tprp-bar .chk svg{width:9px;height:9px;fill:none;stroke:#fff;stroke-width:3;stroke-linecap:round;stroke-linejoin:round;opacity:0;transform:scale(.6);transition:all .15s}
  .tprp-bar.on .chk{background:var(--tp);border-color:var(--tp)}
  .tprp-bar.on .chk svg{opacity:1;transform:scale(1)}
  .tprp-bar .lab{width:38px;flex:none}
  .tprp-bar .track{flex:1;height:5px;border-radius:3px;background:rgba(255,255,255,.08);overflow:hidden}
  .tprp-bar .track i{display:block;height:100%;background:var(--tp);border-radius:3px}
  .tprp-bar .pct{width:30px;text-align:right;flex:none;color:rgba(255,255,255,.4)}
  .tprp-write-wrap{margin-top:16px}
  .tprp-write{display:flex;align-items:center;justify-content:center;gap:7px;margin-top:12px;padding:10px 14px;border-radius:10px;background:var(--tp);color:#fff;font:700 12.5px var(--sans,-apple-system,Arial,sans-serif);text-decoration:none;transition:all .18s}
  .tprp-write:hover{background:#00a06c;transform:translateY(-1px)}
  .tprp-write svg{width:14px;height:14px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
</style>
@endpush
{{-- Load the TrustBox bootstrap script only here (not sitewide) — independent of
     config('ukv.trustpilot.enabled'), which gates the global toggle in the layout.
     This keeps the real interactive widget scoped to wherever this panel renders
     (currently just /reviews) without switching Trustpilot on for the rest of the site. --}}
<script src="https://widget.trustpilot.com/bootstrap/v5/tp.widget.bootstrap.min.js" async></script>
@endonce
<script>
(function(){
  function initTrustBox(el){
    if (!el) return;
    if (window.Trustpilot) { window.Trustpilot.loadFromElement(el, true); return; }
    var tries = 0;
    var t = setInterval(function(){
      tries++;
      if (window.Trustpilot) { clearInterval(t); window.Trustpilot.loadFromElement(el, true); }
      else if (tries > 100) { clearInterval(t); }
    }, 100);
  }
  initTrustBox(document.querySelector('#tprPanel .trustpilot-widget'));
  var writeBtn = document.getElementById('tprWriteBtn');
  if (writeBtn) {
    writeBtn.addEventListener('click', function(){
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({ event: 'trustpilot_write_review_click', link_location: 'reviews_rail' });
    });
  }
})();
</script>
@endif
