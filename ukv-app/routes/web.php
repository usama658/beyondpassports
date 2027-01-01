<?php

use App\Http\Controllers\AppointmentEnquiryController;
use App\Http\Controllers\AppointmentSlotsController;
use App\Http\Controllers\ApplyController;
use App\Http\Controllers\CentreController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\ChecklistDeliveryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\DocumentUploadController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\SubscribeController;
use App\Http\Controllers\TrackController;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

// --- Public site (the content silo) ---
// Content pages are CMS-switchable: each renders its published cms page when UKV_CMS_ENABLED is on,
// otherwise the coded Blade view (per-page toggle + coded fallback). Functional pages (apply,
// checkout, checker, tracker, document upload, DB-driven money pages) intentionally stay coded — a
// block editor would break their forms/logic; see docs/cms-coverage-audit.md.
Route::get('/', fn (\App\Http\Controllers\CmsController $c) => $c->pageOrCoded('home', 'public.home'))->name('home');
// Services hub drafted OFF (config('ukv.services_page.enabled'), env UKV_SERVICES_ENABLED).
// When disabled the route 302-redirects home; route name kept in both branches so url()/links resolve.
if (config('ukv.services_page.enabled')) {
    Route::get('/services', fn (\App\Http\Controllers\CmsController $c) => $c->pageOrCoded('services', 'public.services'))->name('services'); // full-catalogue hub (config('ukv.services'))
} else {
    Route::get('/services', fn () => redirect('/', 302))->name('services');
}
Route::get('/tour-packages', fn (\App\Http\Controllers\CmsController $c) => $c->pageOrCoded('tour-packages', 'public.tours'))->name('tours'); // visa-led tour packages (config('ukv.tours'))
// Visa-checker tool drafted OFF (config('ukv.tools_page.enabled'), env UKV_TOOLS_ENABLED).
// When disabled the route redirects to WhatsApp so every "Check eligibility" CTA still
// converts; route name kept in both branches so url()/links resolve.
if (config('ukv.tools_page.enabled')) {
    Route::view('/tools', 'public.tools')->name('tools'); // stays coded: embeds the interactive checker
} else {
    Route::get('/tools', fn () => redirect()->away(\App\Support\SiteStats::chatUrl()))->name('tools');
}
// Nearest-centre finder (postcode / geolocation -> nearest IDP, VAC, partner centres).
Route::get('/find-a-centre', [CentreController::class, 'page'])->name('centre.page');
Route::get('/find-a-centre/search', [CentreController::class, 'search'])
    ->middleware('throttle:contact')
    ->name('centre.search');
Route::get('/driving-abroad', fn () => redirect(config('ukv.services_page.enabled') ? '/services' : '/', 301))->name('idp');
Route::get('/about', fn (\App\Http\Controllers\CmsController $c) => $c->pageOrCoded('about', 'public.about'))->name('about'); // CMS-served when enabled + published, else coded
Route::view('/contact', 'public.contact')->name('contact'); // stays coded: carries the contact form (POST /contact)
Route::get('/contact/thank-you', [ContactController::class, 'thanks'])->name('contact.thanks');
Route::get('/legal', fn (\App\Http\Controllers\CmsController $c) => $c->pageOrCoded('legal', 'public.legal'))->name('legal');
// /compare DRAFTED (config ukv.compare.enabled). While off, redirect home. Flip UKV_COMPARE_ENABLED=true.
Route::get('/compare', fn (\App\Http\Controllers\CmsController $c) => config('ukv.compare.enabled')
    ? $c->pageOrCoded('compare', 'public.compare')
    : redirect('/'))->name('compare');
// Standalone paid-traffic landing page (Speed/outcome). Orphaned by design:
// noindex, NOT in nav/footer, NOT in SitemapController. Reachable by URL only.
// Paid-traffic landing pages (site-theme light). Orphaned: noindex, NOT in nav/footer/sitemap.
// Landing pages are CMS-switchable (content-only marketing), so the team can iterate copy without a deploy.
Route::get('/schengen-visa-agent', fn (\App\Http\Controllers\CmsController $c) => $c->pageOrCoded('schengen-visa-agent', 'public.lp-speed'))->name('lp.speed'); // Speed LP on /schengen-visa-agent; key aligned to URL
// Original dark-premium version of the Speed LP, kept on request.
Route::get('/schengen-visa-agent-premium', fn (\App\Http\Controllers\CmsController $c) => $c->pageOrCoded('schengen-visa-agent-premium', 'public.lp-speed-original'))->name('lp.speed.original');
Route::get('/schengen-visa-refusal-risk', fn (\App\Http\Controllers\CmsController $c) => $c->pageOrCoded('schengen-visa-refusal-risk', 'public.lp-fear'))->name('lp-fear');
Route::get('/schengen-visa-appointment', fn (\App\Http\Controllers\CmsController $c) => $c->pageOrCoded('schengen-visa-appointment', 'public.lp-appointments'))->name('lp-appointments');
Route::get('/honest-schengen-visa-service', fn (\App\Http\Controllers\CmsController $c) => $c->pageOrCoded('honest-schengen-visa-service', 'public.lp-trust'))->name('lp-trust');
Route::get('/schengen-visa-refused', fn (\App\Http\Controllers\CmsController $c) => $c->pageOrCoded('schengen-visa-refused', 'public.lp-refused'))->name('lp-refused');
Route::redirect('/schengen-visa-help', '/schengen-visa-consultancy', 301); // LP moved to /schengen-visa-consultancy; 301 preserves old inbound links, ad history + link equity
Route::get('/guides', [GuideController::class, 'index'])->name('guides.index');
// Legacy guide slug -> new nested country-guide home (301), registered before the {slug} catch.
Route::redirect('/guides/do-uk-travellers-need-visa-turkey', '/visa/turkey/do-i-need-a-visa', 301);
Route::get('/guides/{slug}', [GuideController::class, 'show'])->name('guides.show');
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews');

// --- Document-checklist tool (value-first lead magnet; reuses the requirements engine) ---
Route::get('/document-checklist', [ChecklistController::class, 'tool'])->name('checklist.tool');
Route::post('/document-checklist', [ChecklistController::class, 'result'])
    ->middleware('throttle:contact')
    ->name('checklist.result');
// Post-wizard thank-you: confirms the emailed checklist + auto-redirects to WhatsApp (result page drafted).
Route::get('/document-checklist/sent/{checklistRequest}', [ChecklistController::class, 'thanks'])->name('checklist.thanks');
Route::get('/checklist/{checklistRequest}', [ChecklistController::class, 'show'])->name('checklist.show');
Route::post('/checklist/{checklistRequest}/checkout', [ChecklistController::class, 'checkout'])
    ->name('checklist.checkout');
// Instant, no-contact downloads (value-first): printable PDF + calendar reminder.
Route::get('/checklist/{checklistRequest}/print', [ChecklistController::class, 'printable'])->name('checklist.print');
Route::get('/checklist/{checklistRequest}/calendar.ics', [ChecklistController::class, 'calendar'])->name('checklist.calendar');
Route::post('/checklist/{checklist}/send', [ChecklistDeliveryController::class, 'send'])
    ->middleware('throttle:contact')
    ->name('checklist.send');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
// Footer newsletter opt-in (consent-gated marketing capture).
Route::post('/subscribe', [SubscribeController::class, 'store'])->middleware('throttle:contact')->name('subscribe.store');
// Landing-page appointment/eligibility enquiry — background lead capture (form still opens WhatsApp).
Route::post('/appointment-enquiry', [AppointmentEnquiryController::class, 'store'])
    ->middleware('throttle:contact')->name('appointment.enquiry');

// --- Apply funnel --- (DRAFTED when UKV_APPLY_ENABLED=false: 302-redirects home)
if (config('ukv.apply.enabled')) {
    Route::view('/apply', 'public.apply')->name('apply'); // eligibility-aware intake form (POSTs to apply.store)
    Route::post('/apply', [ApplyController::class, 'store'])->name('apply.store');
    Route::get('/apply/thank-you', [ApplyController::class, 'thanks'])->name('apply.thanks');
} else {
    Route::get('/apply', fn () => redirect('/', 302))->name('apply');
    Route::post('/apply', fn () => redirect('/', 302))->name('apply.store');
    Route::get('/apply/thank-you', fn () => redirect('/', 302))->name('apply.thanks');
}

// --- Checkout (standard lane -> Stripe hosted Checkout) ---
Route::match(['get', 'post'], '/checkout/{order:order_ref}', [CheckoutController::class, 'create'])
    ->name('checkout.create');
Route::get('/checkout/{order:order_ref}', [CheckoutController::class, 'create'])->name('checkout.show');

// --- Stripe webhook (CSRF-exempt via bootstrap/app.php) ---
Route::post('/stripe/webhook', StripeWebhookController::class)->name('stripe.webhook');

// Stripe config status (no secrets exposed) — confirms whether the server picked up keys.
Route::get('/health/stripe', function () {
    $secret = (string) config('services.stripe.secret');
    return response()->json([
        'secret_configured' => $secret !== '',
        'secret_mode' => str_starts_with($secret, 'sk_live_') ? 'live'
            : (str_starts_with($secret, 'sk_test_') ? 'test'
            : (str_starts_with($secret, 'rk_') ? 'restricted' : ($secret === '' ? 'none' : 'other'))),
        'webhook_secret_configured' => (string) config('services.stripe.webhook_secret') !== '',
    ]);
})->name('health.stripe');

// Mail + queue config status (no secrets) — confirms whether prod can actually send,
// and whether queued jobs are flowing or piling up in failed_jobs.
Route::get('/health/mail', function () {
    $mailer = (string) config('mail.default');
    $smtp = (array) config('mail.mailers.smtp', []);
    $pending = $failed = null;
    try { $pending = \DB::table('jobs')->count(); } catch (\Throwable $e) {}
    try { $failed = \DB::table('failed_jobs')->count(); } catch (\Throwable $e) {}
    return response()->json([
        'mailer' => $mailer,
        'smtp_host_configured' => ! empty($smtp['host']),
        'smtp_username_configured' => ! empty($smtp['username']),
        'smtp_port' => $smtp['port'] ?? null,
        'from_address' => config('mail.from.address'),
        'queue_connection' => config('queue.default'),
        'jobs_pending' => $pending,
        'jobs_failed' => $failed,
    ]);
})->name('health.mail');

// --- Confirmation / thank-you --- (DRAFTED when UKV_CONFIRMATION_ENABLED=false: 302-redirects home)
if (config('ukv.confirmation.enabled')) {
    Route::get('/confirmation/{order:order_ref}', function (Order $order, \App\Services\RequirementService $requirements) {
        // Document Requirements Engine: pass the personalised checklist (for()) to the view.
        return view('confirmation', [
            'order'    => $order,
            'docItems' => $requirements->for($order),
        ]);
    })->name('confirmation');
} else {
    Route::get('/confirmation/{order:order_ref}', fn () => redirect('/', 302))->name('confirmation');
}

// --- Post-payment document upload --- (DRAFTED when UKV_DOCUMENTS_ENABLED=false: 302-redirects home)
if (config('ukv.documents.enabled')) {
    Route::get('/documents', [DocumentUploadController::class, 'page'])->name('documents');
    Route::post('/documents/upload', [DocumentUploadController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('documents.upload');
    Route::post('/documents/details', [DocumentUploadController::class, 'detail'])->middleware('throttle:10,1')->name('documents.detail'); // post-pay document-detail capture (Document Requirements Engine)
} else {
    Route::get('/documents', fn () => redirect('/', 302))->name('documents');
    Route::post('/documents/upload', fn () => redirect('/', 302))->name('documents.upload');
    Route::post('/documents/details', fn () => redirect('/', 302))->name('documents.detail');
}

// --- Public destination money pages (DB-driven, SEO) ---
Route::get('/schengen-visa', [DestinationController::class, 'index'])->name('destinations.index');
Route::redirect('/destinations', '/schengen-visa', 301); // legacy slug → canonical Schengen visa page
// Bold LP (dual-lane hero + case-file) now lives here — moved from /schengen-visa-help (301).
// CMS key stays 'schengen-visa-help' (internal, unchanged); coded fallback = public.lp-bold.
// Retired 2026-09-04: the old lp-bold consultancy page is parked at -old (noindexed). The main
// /schengen-visa-consultancy slug now serves the compliant lp-v2 consultancy variant (see below).
Route::get('/schengen-visa-consultancy-old', fn (\App\Http\Controllers\CmsController $c) => $c->pageOrCoded('schengen-visa-help', 'public.lp-bold'))->name('lp-bold');
// Schengen Visa Agency LP (standalone brand-themed page). Coded fallback = public.lp-agency.
Route::get('/schengen-visa-agency', fn (\App\Http\Controllers\CmsController $c) => $c->pageOrCoded('schengen-visa-agency', 'public.lp-agency'))->name('lp-agency');
// lp-v2 money page (UK eVisa Schengen hero). Serves the static public/lp-v2-preview.html at a clean
// slug. Still noindex,nofollow in the file (preview) until the go-live decision (index + canonical vs
// the /schengen-visa-consultancy money page to avoid duplicate-content cannibalisation).
// Routed through LpVariantController (like the variants) so it inherits the injected site-wide
// analytics head (GTM/GA4/consent); default variant key = no hero swap.
Route::get('/schengen-visa-services-uk', [\App\Http\Controllers\LpVariantController::class, 'show'])->defaults('variant', 'services-uk')->name('schengen-visa-services-uk');
// Keyword variants of the same lp-v2 page: LpVariantController swaps only the hero per route
// (config ukv.lp_variants). One source file, no copies. Still noindex until the go-live call.
Route::get('/schengen-visa-assistance', [\App\Http\Controllers\LpVariantController::class, 'show'])->defaults('variant', 'assistance')->name('schengen-visa-assistance');
// Old appointment slug retired (Google Ads govt-services policy). 301 to the advisory page; update the ad Final URL too.
Route::redirect('/schengen-visa-appointment-help', '/schengen-visa-assistance', 301);
Route::get('/schengen-visa-application-help', [\App\Http\Controllers\LpVariantController::class, 'show'])->defaults('variant', 'application-help')->name('schengen-visa-application-help');
Route::get('/schengen-visa-agents-uk', [\App\Http\Controllers\LpVariantController::class, 'show'])->defaults('variant', 'agents-uk')->name('schengen-visa-agents-uk');
// Consultancy slug now serves the lp-v2 template (replaced the retired lp-bold page, which moved to -old).
Route::get('/schengen-visa-consultancy', [\App\Http\Controllers\LpVariantController::class, 'show'])->defaults('variant', 'consultancy')->name('schengen-visa-consultancy');
// Frozen snapshot of /schengen-visa-consultancy as it stood on 2026-11-29 (before further hero-section
// work on the live slug), kept at its own URL so the "before" version stays reachable and comparable.
// Static file, served as-is — NOT routed through LpAssembler, so it never drifts with later changes.
Route::get('/schengen-visa-consultancy-new', fn () => response(file_get_contents(public_path('schengen-visa-consultancy-new.html')), 200)->header('Content-Type', 'text/html; charset=UTF-8'))->name('schengen-visa-consultancy-new');
// Frozen snapshot of the original (18 Nov) hero quiz, for team review before any decision to
// restore it. Same pattern as -new above: static passthrough, NOT routed through LpAssembler,
// so this stays the true original and never drifts. Lead-capture buttons won't submit (no
// injected lp-flow/analytics/UTM shim on a frozen file, by design) - visual/copy review only.
Route::get('/schengen-visa-consultancy-original', fn () => response(file_get_contents(public_path('lp-v2-preview-old.html')), 200)->header('Content-Type', 'text/html; charset=UTF-8'))->name('schengen-visa-consultancy-original');
// Country money pages (premium france-gold template, identity-swapped per country). Served like the
// lp-v2 variants: static public file (public/lp-<country>.html) + injected analytics/consent head.
// Indexable. Whitelisted so it never shadows other routes. Copy refined per country post-launch.
Route::get('/schengen-visa/{country}', function (string $country) {
    $path = public_path('lp-'.$country.'.html');
    abort_unless(is_file($path), 404);
    $html = (string) file_get_contents($path);
    // Analytics/consent head + the shared modal flow, locked to this page's country (the
    // `where` constraint below guarantees $iso is set) + lead attribution. Single source
    // of truth via LpAssembler (see app/Support/LpAssembler.php).
    $iso = ['france' => 'fr', 'spain' => 'es', 'germany' => 'de', 'netherlands' => 'nl', 'italy' => 'it', 'switzerland' => 'ch', 'belgium' => 'be', 'iceland' => 'is'][$country];
    // Slot tile(s): the static file bakes a fixed "32" (clone artifact, same on every country).
    // When the dynamic weekly pool is on, hydrate every tile with this page's country's REAL
    // remaining (App\Support\SlotBoard) so the hero matches the /schengen-visa board and is
    // honest. Single mechanism shared with the lp-v2 pages (see LpVariantController).
    if (config('ukv.slots.dynamic')) {
        $html = \App\Support\SlotTiles::hydrate($html, ucfirst($country));
    }
    $html = \App\Support\LpAssembler::inject($html, ['dest' => ucfirst($country), 'iso' => $iso]);
    return response($html, 200)->header('Content-Type', 'text/html; charset=UTF-8');
})->where('country', 'france|spain|netherlands|germany|italy|switzerland|belgium|iceland')->name('schengen-visa-country');
// Honour the trailing-slash form the slugs were chosen with.
Route::redirect('/schengen-visa/france/', '/schengen-visa/france', 301);
Route::redirect('/schengen-visa/spain/', '/schengen-visa/spain', 301);
Route::redirect('/schengen-visa/netherlands/', '/schengen-visa/netherlands', 301);
Route::redirect('/schengen-visa/germany/', '/schengen-visa/germany', 301);
Route::redirect('/schengen-visa/italy/', '/schengen-visa/italy', 301);
Route::redirect('/schengen-visa/switzerland/', '/schengen-visa/switzerland', 301);
Route::redirect('/schengen-visa/belgium/', '/schengen-visa/belgium', 301);
Route::redirect('/schengen-visa/iceland/', '/schengen-visa/iceland', 301);
// Dedicated thank-you for the Bold LP hero case form (WhatsApp-only lead; data via sessionStorage, no PII in URL).
Route::view('/schengen-visa-consultancy/thank-you', 'public.lp-thanks')->name('lp-bold.thanks');
// LP hero case-form lead: emails the lead to the owner inbox before the WhatsApp hand-off. Throttled; CSRF-exempt + honeypot.
Route::post('/schengen-visa-consultancy/lead', [\App\Http\Controllers\LpLeadController::class, 'store'])->middleware('throttle:12,1')->name('lp-bold.lead');
// Drafted: /visa/schengen duplicated the stronger /schengen-visa hub (which has its own region
// tabs + searchable grid). 301 to the canonical page. Controller schengen() + destinations.schengen
// view are kept in code, dormant, so this is reversible — restore the Route::get to un-draft.
Route::redirect('/visa/schengen', '/schengen-visa', 301);
// Public per-centre appointment slots (JSON) for the /schengen-visa slot picker.
Route::get('/appointments/slots', [AppointmentSlotsController::class, 'index'])
    ->middleware('throttle:60,1')->name('appointments.slots');
// /visa/france destination-page PILOT (competitor-SWOT-driven, docs/competitor-swot.md). STAGING:
// renders when config('ukv.destinations.france_pilot') is on OR with ?preview=bp2026 (noindex-safe
// while the flag is off since the drafted redirect below stays canonical). Registered BEFORE the
// generic {destination:slug} route so it takes precedence.
Route::get('/visa/france', function () {
    if (config('ukv.destinations.france_pilot') || request('preview') === 'bp2026') {
        return response(view('public.visa-france'))->header('X-Robots-Tag', config('ukv.destinations.france_pilot') ? 'all' : 'noindex, nofollow');
    }
    return redirect('/schengen-visa', 302);
})->name('visa.france');
Route::get('/visa/{destination:slug}', [DestinationController::class, 'show'])->name('destinations.show');
// Nested country guide (spoke) — constrained to the 15 known topic slugs so it never shadows
// a real destination slug or the money page above.
Route::get('/visa/{destination:slug}/{topic}', [GuideController::class, 'showCountry'])
    ->where('topic', 'do-i-need-a-visa|documents|passport-validity|processing-time|how-to-apply|cost|when-to-apply|children|refused|uk-residents|transit|visa-on-arrival|entries|driving|health')
    ->name('guides.country');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// --- Local-only design-preview pick capture (dev loop; never registered in production) ---
if (! app()->isProduction()) {
    Route::get('/__pick', function (\Illuminate\Http\Request $request) {
        file_put_contents(storage_path('design_pick.json'), json_encode([
            'section' => $request->query('section'),
            'pick' => $request->query('pick'),
            'note' => $request->query('note'),
            'ts' => time(),
        ]));
        return response()->json(['ok' => true]);
    });
}

// --- Public status tracker ---
// DRAFTED when UKV_TRACK_ENABLED=false: a public "Track application" page can read like an
// official government status service, so it is hidden. Links are already gated on the same flag;
// this also gates the ROUTE so direct hits to /track 302-redirect home instead of rendering.
// Flip UKV_TRACK_ENABLED=true to relaunch the tracker.
if (config('ukv.track.enabled')) {
    Route::get('/track', [TrackController::class, 'show'])->name('track.show');
    Route::post('/track/lookup', [TrackController::class, 'lookup'])
        ->middleware('throttle:tracker')
        ->name('track.lookup');
} else {
    Route::get('/track', fn () => redirect('/', 302))->name('track.show');
    Route::post('/track/lookup', fn () => redirect('/', 302))->name('track.lookup');
}

// CMS draft preview (Admin/Editor only) — renders a page's blocks regardless of publish status.
// Auth is handled inside the controller so guests land on the Filament admin login.
Route::get('/cms/preview/{page}', [\App\Http\Controllers\CmsController::class, 'preview'])->name('cms.preview');

// Appointment hub (Portugal) — STAGING. Live and reachable so the team can review it on the real
// site chrome, but kept out of search: X-Robots-Tag noindex,nofollow on every response, and the
// /staging prefix in the URL so nobody mistakes it for the production path (which will be
// /schengen-appointments-uk/portugal/). Also excluded from sitemap.xml by virtue of not being
// listed there. Registered BEFORE the CMS catch-all so the slug is never swallowed.
Route::get('/staging/schengen-appointments-uk/portugal', fn () => response(view('public.appointments-portugal'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.portugal');
Route::get('/staging/schengen-appointments-uk/france', fn () => response(view('public.appointments-france'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.france');
Route::get('/staging/schengen-appointments-uk/spain', fn () => response(view('public.appointments-spain'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.spain');
Route::get('/staging/schengen-appointments-uk/italy', fn () => response(view('public.appointments-italy'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.italy');
Route::get('/staging/schengen-appointments-uk/netherlands', fn () => response(view('public.appointments-netherlands'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.netherlands');
Route::get('/staging/schengen-appointments-uk/greece', fn () => response(view('public.appointments-greece'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.greece');
Route::get('/staging/schengen-appointments-uk/poland', fn () => response(view('public.appointments-poland'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.poland');
Route::get('/staging/schengen-appointments-uk/germany', fn () => response(view('public.appointments-germany'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.germany');
Route::get('/staging/schengen-appointments-uk/denmark', fn () => response(view('public.appointments-denmark'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.denmark');
Route::get('/staging/schengen-appointments-uk/iceland', fn () => response(view('public.appointments-iceland'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.iceland');
Route::get('/staging/schengen-appointments-uk/norway', fn () => response(view('public.appointments-norway'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.norway');
Route::get('/staging/schengen-appointments-uk/switzerland', fn () => response(view('public.appointments-switzerland'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.switzerland');
Route::get('/staging/schengen-appointments-uk/luxembourg', fn () => response(view('public.appointments-luxembourg'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.luxembourg');
Route::get('/staging/schengen-appointments-uk/romania', fn () => response(view('public.appointments-romania'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.romania');
Route::get('/staging/schengen-appointments-uk/slovakia', fn () => response(view('public.appointments-slovakia'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.slovakia');
Route::get('/staging/schengen-appointments-uk/slovenia', fn () => response(view('public.appointments-slovenia'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.slovenia');
Route::get('/staging/schengen-appointments-uk/austria', fn () => response(view('public.appointments-austria'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.austria');
Route::get('/staging/schengen-appointments-uk/belgium', fn () => response(view('public.appointments-belgium'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.belgium');
Route::get('/staging/schengen-appointments-uk/bulgaria', fn () => response(view('public.appointments-bulgaria'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.bulgaria');
Route::get('/staging/schengen-appointments-uk/croatia', fn () => response(view('public.appointments-croatia'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.croatia');
Route::get('/staging/schengen-appointments-uk/czechia', fn () => response(view('public.appointments-czechia'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.czechia');
Route::get('/staging/schengen-appointments-uk/estonia', fn () => response(view('public.appointments-estonia'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.estonia');
Route::get('/staging/schengen-appointments-uk/finland', fn () => response(view('public.appointments-finland'))
    ->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('staging.appointments.finland');

// --- CMS catch-all (MUST be last). Only fires for slugs no coded route claimed, and only when
// UKV_CMS_ENABLED is on and the page is a published cms page. Otherwise 404 -> nothing changes.
Route::get('/{slug}', [\App\Http\Controllers\CmsController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('cms.show');
