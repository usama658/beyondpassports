{{--
  Breadcrumb trail for the appointment hub pages: the visible nav and the
  BreadcrumbList JSON-LD, from one array, rendered server-side.

  Takes $crumbs as a list of ['name' => string, 'url' => string|null].
  A null url means "no page to link to yet": the crumb renders as plain text and
  its ListItem carries no "item", which is how schema.org expects an unlinkable
  crumb to appear. Do not point a crumb at a URL that 404s instead, the schema is
  generated from this same array and would carry the dead link with it.

  The last crumb is always the current page: it is never linked and gets
  aria-current="page", per the usual pattern.

  Replaces three things the hubs each carried their own copy of: this markup, the
  .bcrumb CSS (now in ukv.css), and a ~55-line runtime builder that read the DOM
  back and assembled the JSON-LD in JavaScript. Server-side is strictly better
  here, because crawlers that do not execute JS, which is most of them apart from
  Googlebot, previously saw no breadcrumb at all.

  The other breadcrumbs on the site (guides/show, silo/*) already do this
  correctly with their own styling and are intentionally not routed through here.
--}}
@php
    $__crumbs = collect($crumbs ?? [])->values();
    $__last = $__crumbs->count() - 1;
    $__ld = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $__crumbs->map(function ($c, $i) use ($__last) {
            $item = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c['name']];
            // The current page carries no item; neither does a crumb with nowhere to go.
            if ($i !== $__last && ! empty($c['url'])) {
                $item['item'] = url($c['url']);
            }

            return $item;
        })->all(),
    ];
@endphp
@if ($__crumbs->isNotEmpty())
<nav class="bcrumb" aria-label="Breadcrumb"><div class="wrap">
  <ol>
    @foreach ($__crumbs as $i => $crumb)
    <li>@if ($i === $__last)<span aria-current="page">{{ $crumb['name'] }}</span>@elseif (! empty($crumb['url']))<a href="{{ $crumb['url'] }}">{{ $crumb['name'] }}</a>@else<span>{{ $crumb['name'] }}</span>@endif</li>
    @endforeach
  </ol>
</div></nav>
<script type="application/ld+json">{!! json_encode($__ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
