{{--
  Reusable consented-testimonials section (task L4.2 / #184).

  Single source of truth: App\Http\Controllers\ReviewController::all().
  This partial pulls from there by default, so home/about can include it with
  zero extra wiring and never duplicate the copy.

  Privacy: every entry is ANONYMISED + consented — generic attribution only
  ("UK traveller · Egypt eVisa"). No names, faces or identifying details.
  Compliance: nothing here implies a guaranteed visa outcome.

  Params (all optional):
    $limit        int   — how many cards to show (default 3; pass 0 for all)
    $testimonials array — override the source list (e.g. the full set on /reviews)
    $eyebrow      string — section eyebrow text
    $heading      string — section heading
    $showAll      bool   — render a "Read more reviews" link to /reviews (default true)
    $showTrust    bool   — render the real Trustpilot rating panel + case-type/
                           destination/star filters (default false; /reviews
                           turns it on — see trustpilot-rating-panel)
    $pageSize     int    — show only this many rows up front, rest behind a sticky
                           "Load more" bar (default 0 = show every row in $items,
                           no pagination; /reviews passes 5)

  Include (home.blade.php / about.blade.php):
    @include('partials.testimonials')
--}}
@php
    $limit        = $limit        ?? 3;
    $eyebrow      = $eyebrow      ?? 'Trusted by UK travellers';
    $heading      = $heading      ?? 'In our travellers’ words';
    $showAll      = $showAll      ?? true;
    $showTrust    = $showTrust    ?? false;
    $pageSize     = $pageSize     ?? 0;

    $source = $testimonials ?? \App\Http\Controllers\ReviewController::all();
    $items  = ($limit > 0) ? array_slice($source, 0, $limit) : $source;
    $hasMore = $pageSize > 0 && count($items) > $pageSize;

    // Filter vocab for the case-type / destination rail (only rendered when $showTrust).
    $tmfCats = [
        ['key' => 'all', 'label' => 'All reviews'],
        ['key' => 'refusal', 'label' => 'Refusal recovery'],
        ['key' => 'turnaround', 'label' => 'Fast / urgent'],
        ['key' => 'support', 'label' => 'Application support'],
    ];
    $tmfDests = ['All', 'Spain', 'France', 'Greece', 'Luxembourg', 'Other'];
    $tmfCatIcons = [
        'all'        => '<svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>',
        'refusal'    => '<svg viewBox="0 0 24 24"><path d="M12 2 4 5v6c0 5 3.5 8 8 11 4.5-3 8-6 8-11V5l-8-3z"/><path d="m9 12 2 2 4-4"/></svg>',
        'turnaround' => '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 3.5"/></svg>',
        'support'    => '<svg viewBox="0 0 24 24"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/></svg>',
    ];
    $tmfDestIcon = '<svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>';
    $tmfFlagFor = fn ($d) => match ($d) {
        'Spain' => 'es', 'France' => 'fr', 'Greece' => 'gr', 'Luxembourg' => 'lu', 'Other' => 'eu', default => null,
    };
    $tmfCatColor = [
        'all'        => ['tint' => 'rgba(255,255,255,.08)', 'ink' => 'rgba(255,255,255,.65)', 'tint2' => 'rgba(255,255,255,.06)', 'solid' => 'rgba(255,255,255,.4)'],
        'refusal'    => ['tint' => 'rgba(46,154,140,.18)', 'ink' => '#8fd7cb', 'tint2' => 'rgba(46,154,140,.12)', 'solid' => '#2E9A8C'],
        'turnaround' => ['tint' => 'rgba(169,204,218,.2)', 'ink' => '#cfe6ee', 'tint2' => 'rgba(169,204,218,.12)', 'solid' => '#A9CCDA'],
        'support'    => ['tint' => 'rgba(197,150,58,.2)', 'ink' => '#f0d19c', 'tint2' => 'rgba(197,150,58,.12)', 'solid' => '#C5963A'],
    ];
    $tmfCountFor = fn ($key) => $key === 'all' ? count($items) : count(array_filter($items, fn ($t) => ($t['cat'] ?? null) === $key));
    $tmfCountForDest = fn ($d) => $d === 'All' ? count($items) : count(array_filter($items, fn ($t) => ($t['dest'] ?? null) === $d));
@endphp

{{-- Section-local styles for the card grid. Builds on the design-system .quote
     rules in assets/ukv.css; @once guards against double output when included
     alongside the full /reviews page. --}}
@once
@push('head')
<style>
  /* Testimonials — summary rail + review rows (pick E) */
  .tm-wrap{display:grid;grid-template-columns:280px 1fr;gap:34px;align-items:start}
  @media (max-width:760px){.tm-wrap{grid-template-columns:1fr;gap:24px}}

  .tm-sum{position:sticky;top:84px;background:var(--navy);color:#fff;border-radius:16px;padding:26px 24px;overflow:hidden}
  .tm-sum::before{content:"";position:absolute;inset:0;background:radial-gradient(70% 70% at 90% 0,rgba(21,94,122,.30),transparent 60%),radial-gradient(60% 70% at 0 100%,rgba(46,154,140,.30),transparent 62%)}
  .tm-sum > *{position:relative;z-index:2}
  .tm-sum .eyebrow{color:var(--soft);margin:0 0 12px}
  .tm-sum h2{color:#fff;font-size:22px;letter-spacing:-.02em;margin:0 0 10px}
  .tm-sum p{font-size:13px;line-height:1.55;color:rgba(255,255,255,.78);margin:0}
  @media (max-width:760px){.tm-sum{position:static}}

  .tm-tiles{display:flex;gap:3px;margin:0 0 14px}
  .tm-tiles i{width:22px;height:22px;background:var(--stamp);display:flex;align-items:center;justify-content:center;border-radius:3px}
  .tm-tiles i svg{width:13px;height:13px;fill:#fff;stroke:none}

  .tm-rows{display:flex;flex-direction:column;gap:12px}
  .tm-row{display:flex;align-items:center;gap:20px;background:#fff;border:1px solid var(--paper-edge);border-radius:16px;padding:20px 24px;box-shadow:0 10px 30px -24px rgba(0,0,0,.2);margin:0;transition:opacity .25s}
  .tm-row.tmf-dim{opacity:.32}
  .tm-row .tm-flag{flex:none;width:56px;height:56px;border-radius:50%;object-fit:cover;box-shadow:0 0 0 1px rgba(0,0,0,.06)}
  .tm-row .tm-noflag{flex:none;width:56px;height:56px;border-radius:50%;background:#eef0f2;display:flex;align-items:center;justify-content:center;font:800 10px -apple-system,Arial,sans-serif;color:var(--muted)}
  .tm-row .tm-body{flex:1;min-width:0;display:flex;flex-direction:column;gap:10px}
  .tm-row .tm-tiles{margin:0}.tm-row .tm-tiles i{width:18px;height:18px}.tm-row .tm-tiles i svg{width:11px;height:11px}
  .tm-row blockquote{margin:0;font-size:clamp(16px,1.5vw,18px);line-height:1.5;color:var(--navy);font-weight:500}
  .tm-row .meta{display:flex;align-items:center;flex-wrap:wrap;gap:8px 14px;font-size:11.5px;font-weight:700}
  .tm-row .verified{display:inline-flex;align-items:center;gap:6px;color:var(--stamp-text);letter-spacing:.03em}
  .tm-row .verified svg{width:13px;height:13px;fill:none;stroke:var(--stamp);stroke-width:2.4;stroke-linecap:round;stroke-linejoin:round}
  .tm-row .who{color:var(--muted);letter-spacing:.03em;text-transform:uppercase}
  .tm-row .tm-case{display:inline-flex;align-items:center;color:#8a5f1c;background:rgba(197,150,58,.12);border:1px solid rgba(197,150,58,.3);border-radius:999px;padding:4px 10px;letter-spacing:.01em;text-transform:none;font-weight:700}
  .tm-row .tm-date{color:var(--muted);font-weight:600;letter-spacing:.01em;text-transform:none;margin-left:auto}
  @media (max-width:560px){.tm-row{flex-direction:column;align-items:flex-start}.tm-row .tm-date{margin-left:0}}

  /* Case-type / destination filter rail — tint fill (always-on identity) + select-dot */
  .tmf-rule{border-top:1px solid rgba(255,255,255,.1);margin:16px 0 0}
  .tmf-grouplabel{font:700 10px -apple-system,Arial,sans-serif;text-transform:uppercase;letter-spacing:.09em;color:rgba(255,255,255,.4);margin:18px 0 2px 4px}
  .tmf-grouplabel:first-of-type{margin-top:16px}
  .tmf-item{display:flex;align-items:center;gap:11px;padding:9px 6px;cursor:pointer;border-radius:11px;transition:background .18s}
  .tmf-item:hover{background:rgba(255,255,255,.04)}
  .tmf-av{position:relative;width:30px;height:30px;border-radius:50%;background:var(--tmf-tint,rgba(255,255,255,.08));display:flex;align-items:center;justify-content:center;flex:none;color:var(--tmf-ink,rgba(255,255,255,.65));transition:all .2s;overflow:visible}
  .tmf-av svg{width:13px;height:13px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
  .tmf-av img{width:100%;height:100%;object-fit:cover;border-radius:50%}
  .tmf-dot{position:absolute;right:-2px;bottom:-2px;width:9px;height:9px;border-radius:50%;background:var(--gold);border:2px solid var(--navy);opacity:0;transform:scale(.5);transition:all .22s}
  .tmf-item .l{font:600 12.5px -apple-system,Arial,sans-serif;color:rgba(255,255,255,.72);flex:1}
  .tmf-item .c{font:600 11px -apple-system,Arial,sans-serif;color:rgba(255,255,255,.4)}
  .tmf-item.on{background:var(--tmf-tint2,rgba(197,150,58,.1))}
  .tmf-item.on .tmf-av{background:var(--tmf-solid,var(--gold));color:#17202e}
  .tmf-item.on .tmf-dot{opacity:1;transform:scale(1);box-shadow:0 0 8px -1px rgba(197,150,58,.9)}
  .tmf-item.on .l{color:#fff;font-weight:700}
  .tmf-item.on .c{color:var(--tmf-solid,var(--gold))}

  /* Pagination — sticky "Load more" bar */
  .tm-row.tmf-hidden{display:none}
  .tmf-stickywrap{position:relative}
  .tmf-stickybar{position:sticky;bottom:14px;margin-top:12px;display:flex;align-items:center;justify-content:space-between;gap:14px;background:#fff;border:1px solid var(--paper-edge);border-radius:14px;padding:12px 18px;box-shadow:0 18px 40px -20px rgba(0,0,0,.3)}
  .tmf-stickybar span{font:600 12.5px -apple-system,Arial,sans-serif;color:var(--muted)}
  .tmf-stickybar button{display:flex;align-items:center;gap:6px;padding:9px 18px;border-radius:999px;background:var(--navy);color:#fff;font:700 13px -apple-system,Arial,sans-serif;border:0;cursor:pointer}
  .tmf-stickybar button svg{width:13px;height:13px;fill:none;stroke:currentColor;stroke-width:2.4;stroke-linecap:round;stroke-linejoin:round}
</style>
@endpush
@endonce

<section class="alt" aria-labelledby="testimonials-head"><div class="wrap">
  <div class="tm-wrap">

    {{-- Summary rail. The curated quotes below intentionally avoid a schema aggregate
         (see ReviewController), but the real Trustpilot score is a verified third-party
         figure — shown separately below, never blended into the quotes' own "rating". --}}
    <aside class="tm-sum reveal">
      <p class="eyebrow">{{ $eyebrow }}</p>
      <h2 id="testimonials-head">{{ $heading }}</h2>
      <p>Every review here is shared with the traveller's consent and anonymised.</p>

      @unless ($showTrust)
        <div style="margin:10px 0 4px">@include('partials.trustpilot-cta', ['align' => 'left', 'margin' => '0'])</div>
      @endunless

      @if ($showTrust)
        <p class="tmf-grouplabel" style="margin-top:10px">Case type</p>
        <div id="tmfCatList">
          @foreach ($tmfCats as $c)
            @php $o = $tmfCatColor[$c['key']]; @endphp
            <div class="tmf-item{{ $c['key'] === 'all' ? ' on' : '' }}" data-k="{{ $c['key'] }}" style="--tmf-tint:{{ $o['tint'] }};--tmf-ink:{{ $o['ink'] }};--tmf-tint2:{{ $o['tint2'] }};--tmf-solid:{{ $o['solid'] }}">
              <span class="tmf-av">{!! $tmfCatIcons[$c['key']] !!}<span class="tmf-dot"></span></span>
              <span class="l">{{ $c['label'] }}</span>
              <span class="c">{{ $tmfCountFor($c['key']) }}</span>
            </div>
          @endforeach
        </div>

        <p class="tmf-grouplabel">Destination</p>
        <div id="tmfDestList">
          @foreach ($tmfDests as $d)
            @php $flag = $tmfFlagFor($d); @endphp
            <div class="tmf-item{{ $d === 'All' ? ' on' : '' }}" data-d="{{ $d }}" style="--tmf-tint:{{ $tmfCatColor['all']['tint'] }};--tmf-ink:{{ $tmfCatColor['all']['ink'] }};--tmf-tint2:{{ $tmfCatColor['all']['tint2'] }};--tmf-solid:{{ $tmfCatColor['all']['solid'] }}">
              <span class="tmf-av">{!! $flag ? '<img src="https://flagcdn.com/w80/'.$flag.'.png" alt="">' : $tmfDestIcon !!}<span class="tmf-dot"></span></span>
              <span class="l">{{ $d }}</span>
              <span class="c">{{ $tmfCountForDest($d) }}</span>
            </div>
          @endforeach
        </div>
      @endif

      @if ($showAll)
        <p style="margin-top:16px"><a class="rlink" style="font-weight:700;color:var(--soft)" href="{{ url('/reviews') }}">Read more reviews →</a></p>
      @endif
    </aside>

    {{-- Review rows --}}
    <div class="tmf-stickywrap">
    <div class="tm-rows" id="tmRows">
      @foreach ($items as $i => $t)
        <figure class="tm-row reveal{{ ($pageSize > 0 && $i >= $pageSize) ? ' tmf-hidden' : '' }}" data-cat="{{ $t['cat'] ?? '' }}" data-dest="{{ $t['dest'] ?? '' }}" data-stars="{{ $t['rating'] ?? 5 }}">
          @php $tFlag = $tmfFlagFor($t['dest'] ?? null); @endphp
          @if ($tFlag)
            <img class="tm-flag" src="https://flagcdn.com/w80/{{ $tFlag }}.png" alt="{{ $t['dest'] }}">
          @else
            <span class="tm-noflag">EU</span>
          @endif
          <div class="tm-body">
            @if (!empty($t['rating']))
              @php $r = max(1, min(5, (int) $t['rating'])); @endphp
              <span class="tm-tiles" role="img" aria-label="Rated {{ $r }} out of 5">
                @for ($s = 1; $s <= $r; $s++)
                  <i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 2l3 6.5 7 .8-5 4.7 1.4 7L12 18l-6.4 3 1.4-7-5-4.7 7-.8z"/></svg></i>
                @endfor
              </span>
            @endif
            <blockquote>“{{ $t['quote'] }}”</blockquote>
            <figcaption class="meta">
              <span class="verified"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Verified &middot; consented</span>
              @if (!empty($t['tag']))
                <span class="tm-case">{{ $t['tag'] }}</span>
              @endif
              <span class="who">{{ $t['attribution'] }}</span>
              @if (!empty($t['date']))
                <span class="tm-date">{{ $t['date'] }}</span>
              @endif
            </figcaption>
          </div>
        </figure>
      @endforeach
    </div>

    @if ($hasMore)
      <div class="tmf-stickybar" id="tmfStickyBar">
        <span id="tmfStickyLabel">Showing {{ $pageSize }} of {{ count($items) }} reviews</span>
        <button type="button" id="tmfLoadMore">Load more <svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg></button>
      </div>
    @endif
    </div>

  </div>
</div></section>

@if ($hasMore)
<script>
(function(){
  var btn = document.getElementById('tmfLoadMore');
  if (!btn) return;
  btn.addEventListener('click', function(){
    document.querySelectorAll('#tmRows .tmf-hidden').forEach(function(row){ row.classList.remove('tmf-hidden'); });
    document.getElementById('tmfStickyBar').remove();
  });
})();
</script>
@endif

@if ($showTrust)
<script>
(function(){
  var rows = document.querySelectorAll('#tmRows .tm-row');
  var catList = document.getElementById('tmfCatList');
  var destList = document.getElementById('tmfDestList');
  var starBars = document.querySelectorAll('#tprBars .tprp-bar');
  var state = { cat: 'all', dest: 'All', stars: [] };

  function apply(){
    rows.forEach(function(row){
      var mCat = state.cat === 'all' || row.dataset.cat === state.cat;
      var mDest = state.dest === 'All' || row.dataset.dest === state.dest;
      var mStars = state.stars.length === 0 || state.stars.map(String).indexOf(String(row.dataset.stars)) > -1;
      row.classList.toggle('tmf-dim', !(mCat && mDest && mStars));
    });
    if (catList) catList.querySelectorAll('.tmf-item').forEach(function(i){ i.classList.toggle('on', i.dataset.k === state.cat); });
    if (destList) destList.querySelectorAll('.tmf-item').forEach(function(i){ i.classList.toggle('on', i.dataset.d === state.dest); });
    starBars.forEach(function(b){ b.classList.toggle('on', state.stars.map(String).indexOf(String(b.dataset.star)) > -1); });
  }

  if (catList) catList.addEventListener('click', function(e){
    var i = e.target.closest('.tmf-item'); if (!i) return;
    state.cat = i.dataset.k; apply();
  });
  if (destList) destList.addEventListener('click', function(e){
    var i = e.target.closest('.tmf-item'); if (!i) return;
    state.dest = i.dataset.d; apply();
  });
  starBars.forEach(function(b){
    if (b.classList.contains('disabled')) return;
    b.addEventListener('click', function(){
      var star = String(b.dataset.star);
      var idx = state.stars.map(String).indexOf(star);
      if (idx > -1) state.stars.splice(idx, 1); else state.stars.push(star);
      apply();
    });
  });
})();
</script>
@endif
