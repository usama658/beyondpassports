<!doctype html>
<html lang="en-GB">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
{{-- Brand v2 favicons / icons. Root /favicon.ico first (Google favicon spec: 48x48 min,
     crawlable at the domain root); PNG + SVG variants after for browsers that prefer them. --}}
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" type="image/png" sizes="48x48" href="{{ asset('assets/brand/bp-symbol-48.png') }}">
<link rel="icon" href="{{ asset('assets/brand/favicon.svg?v=2') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('assets/brand/apple-touch-icon.png') }}">
<meta name="theme-color" content="#155E7A">
{{-- Trustpilot TrustBox bootstrap (in <head> per Trustpilot's guidance). Gated by the master
     ukv.trustpilot.enabled flag so the whole widget can be toggled off site-wide. --}}
@if (config('ukv.trustpilot.enabled') && config('ukv.trustpilot.business_unit_id'))<script type="text/javascript" src="https://widget.trustpilot.com/bootstrap/v5/tp.widget.bootstrap.min.js" async></script>@endif
@if (config('ukv.pinterest_verify'))<meta name="p:domain_verify" content="{{ config('ukv.pinterest_verify') }}">@endif
@if (config('ukv.google_site_verification'))<meta name="google-site-verification" content="{{ config('ukv.google_site_verification') }}">@endif
@include('partials.meta-pixel')
@include('partials.analytics-head')
@php
  // Blade escapes the value when a section is set inline, as @section('title', $x) does:
  // startSection() runs e($content) before storing it. Everything below is then printed with
  // {{ }}, which escapes again, so any apostrophe came out as &amp;#039; and showed literally
  // in <title>, in og:description and in the image alt text. Decoding once here undoes Blade's
  // first pass; {{ }} still does the real escaping on output, so nothing is printed raw.
  // Section bodies set as blocks rather than inline arrive unescaped, and decoding plain text
  // is a no-op, so they are unaffected.
  $__sect = static fn (string $k): string => html_entity_decode(
      trim($__env->yieldContent($k)), ENT_QUOTES, 'UTF-8'
  );
  $__ogTitle = $__sect('title') ?: 'Travel visa & eVisa help for UK travellers | Beyond Passports';
  $__ogDesc  = $__sect('description') ?: 'Independent UK team that prepares and checks your travel visa or eVisa application before you go abroad. Clear fixed service fees, fast handling, every step tracked. Not a government website.';
  $__ogImg   = $__sect('ogImage') ?: asset('images/og-default.jpg').'?v='.(@filemtime(public_path('images/og-default.jpg')) ?: '1');
  $__ogUrl   = $__sect('canonical') ?: url()->current();
  $__ogImgAlt = $__sect('ogImageAlt') ?: $__ogTitle;
  // Real pixel size of whatever image this page ended up with, read off the file.
  // These were hardcoded to 1200x630, which is right for images/og-default.jpg but
  // wrong for any page overriding ogImage (the destination photos are 800x520), and
  // a declared size that contradicts the bytes makes share cards letterbox or get
  // dropped. getimagesize only reads the file header, which is cheaper than the
  // database round trip the cache store would cost. A remote or missing image gives
  // null and the two tags are then simply not emitted, which is the safe default.
  $__ogImgSize = null;
  $__ogImgPath = parse_url($__ogImg, PHP_URL_PATH);
  if ($__ogImgPath && is_file($__f = public_path(ltrim($__ogImgPath, '/'))) && ($__s = @getimagesize($__f))) {
      $__ogImgSize = [$__s[0], $__s[1]];
  }
@endphp
<title>{{ $__ogTitle }}</title>
<meta name="description" content="{{ $__ogDesc }}">
<link rel="canonical" href="{{ $__ogUrl }}">
{{-- Open Graph / Twitter (defaults; pages override via @section('title'|'description'|'ogImage'|'ogImageAlt'|'canonical'|'ogType')) --}}
<meta property="og:site_name" content="Beyond Passports">
<meta property="og:locale" content="en_GB">
<meta property="og:type" content="@yield('ogType', 'website')">
<meta property="og:title" content="{{ $__ogTitle }}">
<meta property="og:description" content="{{ $__ogDesc }}">
<meta property="og:url" content="{{ $__ogUrl }}">
<meta property="og:image" content="{{ $__ogImg }}">
@if ($__ogImgSize)
<meta property="og:image:width" content="{{ $__ogImgSize[0] }}">
<meta property="og:image:height" content="{{ $__ogImgSize[1] }}">
@endif
<meta property="og:image:alt" content="{{ $__ogImgAlt }}">
<meta name="twitter:card" content="summary_large_image">
{{-- The handle's at-sign is written as the HTML entity on purpose. Blade's
     statement pass reads a bare at-sign followed by a word as a directive, and
     that has already broken compilation once on this codebase (the JSON-LD
     at-keys). HTML decodes the entity, so crawlers still read the real handle. --}}
<meta name="twitter:site" content="&#64;bpschengenvisa">
<meta name="twitter:title" content="{{ $__ogTitle }}">
<meta name="twitter:description" content="{{ $__ogDesc }}">
<meta name="twitter:image" content="{{ $__ogImg }}">
<meta name="twitter:image:alt" content="{{ $__ogImgAlt }}">
{{-- Site-wide entity schema (Organization + WebSite). Emitted once, here, so every page
     declares the same publisher entity with the same @id and the per-page JSON-LD can
     reference it instead of inventing a second Organization node. --}}
@include('partials.schema-org')
{{-- Perf: preload the two font weights that render above the fold (400 body, 800 headings)
     so text paint doesn't wait on CSS parse -> font discovery. Other weights load on demand. --}}
<link rel="preload" href="{{ asset('fonts/outfit-400.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/outfit-800.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preconnect" href="https://flagcdn.com">
{{-- Published copy of the coded design system (public/assets/ukv.css).
     Cache-bust by file mtime so CSS edits reach browsers/CDN without a manual purge. --}}
<link rel="stylesheet" href="{{ asset('assets/ukv.css') }}?v={{ @filemtime(public_path('assets/ukv.css')) ?: '1' }}">
@stack('head')
<noscript><style>.reveal{opacity:1!important;transform:none!important}</style></noscript>
</head>
<body data-page="{{ Route::currentRouteName() ?: trim(request()->path(), '/') ?: 'home' }}" data-page-path="/{{ ltrim(request()->path(), '/') }}">
@if (! config('ukv.cookie_banner', false) && config('ukv.gtm_id'))<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('ukv.gtm_id') }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>@endif
<a class="skip-link" href="#main">Skip to main content</a>
@include('partials.announcement-bar')
@include('partials.site-header')

{{-- Reusable inline SVG symbol library: skyline silhouette + UKV stamp.
     Self-contained so the public money pages render fully without the front host's
     ukv-illustrations.js. Hidden defs only — referenced via <use href="#..."> below. --}}
@include('partials.svg-symbols')

<main id="main">
@yield('content')
</main>

@include('partials.wa-float')

@include('partials.site-footer')

@include('partials.gtm-tracking')
{{-- Lead attribution: gclid/UTM capture, WhatsApp ref + CRM beacon. Site-wide, one source of truth. --}}
@include('partials.utm-capture')
@include('partials.site-scripts')
@include('partials.select-enhance')
@include('partials.trustpilot-invite')
</body>
</html>
