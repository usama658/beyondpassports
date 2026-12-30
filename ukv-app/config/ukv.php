<?php

return [
    // Public base URL (the coded front-end host, e.g. Netlify) used in email links.
    'base_url' => env('UKV_BASE_URL', ''),

    // GDPR document retention: purge stored docs this many days after order closure.
    'doc_retention_days' => env('UKV_DOC_RETENTION_DAYS', 90),

    // Owner/ops digest recipient (daily pending-actions email).
    // 2026-08-16: moved hello@ -> info@ (Gmail-backed inbox); all internal/ops mail now lands there.
    'owner_email' => env('UKV_OWNER_EMAIL', 'info@beyondpassports.co.uk'), // contact/callback leads land here (master inbox)

    // LP lead-capture recipient (hero case form, board desktop modal, LP appointment enquiries).
    // Separate from owner_email so sales leads route to the info@ Gmail inbox while ops/contact
    // mail stays on the hello@ master inbox.
    'leads_email' => env('UKV_LEADS_EMAIL', 'info@beyondpassports.co.uk'),

    // Content CMS (theme-safe block builder). OFF by default: public pages render their existing
    // coded Blade until a page is explicitly switched to cms mode AND published.
    'cms' => [
        'enabled' => env('UKV_CMS_ENABLED', false),
    ],

    // Show service-fee PRICES on marketing surfaces (home/destination cards, header mega-menu,
    // money-page tier amounts, Offer schema). When false, those become "fee — on request" /
    // "View" and the tier buttons become quote CTAs. The apply-step price and the order receipt
    // are ALWAYS shown (consumer law) and are not affected. Flip with: php artisan ukv:prices on|off
    'show_prices' => (bool) env('UKV_SHOW_PRICES', true),

    // Public contact details — surfaced site-wide (topbar, footer, contact page, CTAs).
    'phone' => env('UKV_PHONE', '+44 7882 747584'),      // human-readable display
    'phone_e164' => env('UKV_PHONE_E164', '+447882747584'),  // for tel: links
    'phone_de' => env('UKV_PHONE_DE', '+49 30 0000 0000'),   // Germany display — PLACEHOLDER until real number set
    'phone_de_e164' => env('UKV_PHONE_DE_E164', '+4930000000'),// Germany tel: link — PLACEHOLDER
    // Master toggle for the DE/Europe phone line site-wide. OFF until a real number
    // is live; set UKV_SHOW_DE_PHONE=true to surface it everywhere again.
    'show_de_phone' => filter_var(env('UKV_SHOW_DE_PHONE', false), FILTER_VALIDATE_BOOLEAN),
    'whatsapp' => env('UKV_WHATSAPP', '447882747584'),   // wa.me number (digits only)
    'whatsapp_secondary' => env('UKV_WHATSAPP_SECONDARY', '447882747584'), // 2nd line (+44 7882 747584); "Talk to an Expert" CTAs route here
    'email' => env('UKV_EMAIL', 'hello@beyondpassports.co.uk'),  // public enquiries inbox
    'email_billing' => env('UKV_EMAIL_BILLING', 'billing@beyondpassports.co.uk'), // reply-to on receipt + refund emails (forward to hello@)
    'email_adviser' => env('UKV_EMAIL_ADVISER', 'adviser@beyondpassports.co.uk'), // named "reach us directly" line on /about (forward to hello@)

    // Travel-insurance INTRODUCER (FCA-safe signpost only). Beyond Passports does NOT sell or arrange
    // insurance and takes no charge — this is an optional affiliate link to an FCA-authorised
    // partner. Leave blank to show a neutral "ask us" note instead of a link.
    'insurance_partner_name' => env('UKV_INSURANCE_PARTNER', ''),  // e.g. AcmeTravelCover
    'insurance_partner_url' => env('UKV_INSURANCE_URL', ''),       // affiliate/landing URL

    // Document-checklist tool: calendar-reminder timing (days). The .ics "start your application
    // by" deadline = travel_date − default_processing_days − deadline_buffer_days.
    'checklist' => [
        // The on-page /checklist/{token} result page is DRAFTED (off). The wizard now emails the
        // checklist + redirects to WhatsApp via a thank-you page. Flip to true (or set
        // UKV_CHECKLIST_RESULT_ENABLED=true) to restore the on-screen result, PDF, calendar + paid tiers.
        'result_enabled' => (bool) env('UKV_CHECKLIST_RESULT_ENABLED', false),
        'default_processing_days' => (int) env('UKV_CHECKLIST_PROCESSING_DAYS', 21),
        'deadline_buffer_days' => (int) env('UKV_CHECKLIST_BUFFER_DAYS', 7),
        // Sticky quick-action bar on the result page (save/email/share/apply always reachable).
        // Set UKV_CHECKLIST_STICKY_BAR=false to revert to the original scroll-only layout.
        'sticky_action_bar' => (bool) env('UKV_CHECKLIST_STICKY_BAR', true),
    ],

    // Public status tracker (/track). DRAFTED (off) — the page + lookup redirect home and the
    // tool card / footer link are hidden. Flip to true (or UKV_TRACK_ENABLED=true) to relaunch.
    'track' => [
        'enabled' => (bool) env('UKV_TRACK_ENABLED', false),
    ],

    // Funnel pages that can read like an official government application / document-submission /
    // status portal are DRAFTED for compliance (Google Ads / not-the-government). Each page's
    // route 302-redirects home when off, and links to it are gated on the same flag. The
    // WhatsApp "Check eligibility" path stays live. Flip the matching env true to relaunch.
    'apply' => [
        'enabled' => (bool) env('UKV_APPLY_ENABLED', false),
    ],
    'documents' => [
        'enabled' => (bool) env('UKV_DOCUMENTS_ENABLED', false),
    ],
    'confirmation' => [
        'enabled' => (bool) env('UKV_CONFIRMATION_ENABLED', false),
    ],

    // Appointment slot modal: when time_picker is OFF, choosing a day is the final
    // selection (no per-day time chips) — the exact time is confirmed live on WhatsApp.
    // Flip UKV_APPT_TIME_PICKER=true to bring the time-of-day step back.
    'appointments' => [
        'time_picker' => (bool) env('UKV_APPT_TIME_PICKER', false),
    ],

    // Legal pages: the "draft / have a solicitor review" banners are hidden by
    // default so they never show on the live site. Only flip this back on once a
    // qualified solicitor has actually reviewed (or is being featured for) the copy.
    'legal' => [
        'draft_notice' => (bool) env('UKV_LEGAL_DRAFT_NOTICE', false),
    ],

    // Services hub page (/services). Drafted OFF: when false the route 302-redirects
    // home and every link to it (nav, footers, sitemap) is hidden. Flip
    // UKV_SERVICES_ENABLED=true to relaunch. The catalogue itself lives in 'services' below.
    'services_page' => [
        'enabled' => (bool) env('UKV_SERVICES_ENABLED', false),
    ],

    // Visa-checker tool page (/tools). Drafted OFF: when false the route redirects
    // to WhatsApp (so every "Check eligibility" CTA still converts) and the tool is
    // hidden from nav + sitemap. Flip UKV_TOOLS_ENABLED=true to relaunch the checker.
    'tools_page' => [
        'enabled' => (bool) env('UKV_TOOLS_ENABLED', false),
    ],

    // Schengen consultancy landing (/schengen-visa-consultancy). DRAFTED OFF: when false the route
    // 301-redirects to /schengen-visa, is dropped from the sitemap, and /schengen-visa self-canonicals
    // (instead of pointing here). Flip UKV_CONSULTANCY_ENABLED=true to relaunch.
    'consultancy_page' => [
        'enabled' => (bool) env('UKV_CONSULTANCY_ENABLED', false),
    ],

    // Per-country money pages (/visa/{slug}) + country guide pages (/visa/{slug}/{topic}).
    // DRAFTED (off) — both 302-redirect to /schengen-visa and are dropped from the sitemap, so
    // only the single /schengen-visa hub is live. Flip UKV_COUNTRY_PAGES_ENABLED=true to relaunch.
    'destinations' => [
        'country_pages_enabled' => (bool) env('UKV_COUNTRY_PAGES_ENABLED', false),
        // /visa/france destination-page pilot (new LP-grade template). OFF = staging: the page only
        // renders with ?preview=bp2026 (noindexed); public URL keeps redirecting to /schengen-visa.
        'france_pilot' => (bool) env('UKV_FRANCE_PILOT', false),
    ],

    // Refund-promise UI on /schengen-visa-consultancy (public.lp-bold). OFF for now — hides every
    // "100% refund if refused" block (hero stamp, hero seal, form trust line, "Every Penny Back"
    // band, ask-form chip, refund seal band, FAQ refund sentence, meta claim). Fully reversible:
    // flip UKV_REFUND_PROMISE_ENABLED=true to restore all of it. Honesty caveats stay either way.
    'refund_promise_enabled' => (bool) env('UKV_REFUND_PROMISE_ENABLED', false),

    // "Apply yourself vs us" comparison page (/compare). DRAFTED (off) — redirects home, dropped
    // from the sitemap, footer link hidden. Flip UKV_COMPARE_ENABLED=true to relaunch.
    'compare' => [
        'enabled' => (bool) env('UKV_COMPARE_ENABLED', false),
    ],

    // Appointment slots. auto_hold_on_apply tentatively reserves the soonest slot at a centre we
    // book at when an in-person/biometric order is created (online visas are skipped). The short
    // hold (minutes) auto-releases via slots:release-expired if the customer doesn't proceed.
    'slots' => [
        'auto_hold_on_apply' => (bool) env('UKV_SLOTS_AUTO_HOLD', true),
        'hold_minutes' => (int) env('UKV_SLOTS_HOLD_MINUTES', 60),
        // Public surfaces (board + slot-picker modal) show WEEK labels ("This Week Aug 2026",
        // "Next Week Aug 2026", "3rd Week Aug 2026") instead of exact dates when true. The real
        // date is kept behind each modal week-chip (holds the soonest slot in that week) and
        // confirmed with the client live on WhatsApp. Off => exact dates as before.
        'week_labels' => (bool) env('UKV_SLOT_WEEK_LABELS', false),

        // Board cards feature only the SLOT COUNT ("Slots open / N / in next 90 days"), centred,
        // instead of the next-available date/week. Overrides week_labels for the board body.
        'count_focus' => (bool) env('UKV_SLOT_COUNT_FOCUS', false),

        // Board renders as a DEPARTURES-BOARD list of rows (flag · country · Next: week · status ·
        // big slot count · WhatsApp "Secure now") instead of the card grid. Mode 4. Run only one of
        // week_labels / count_focus / rows at a time.
        'rows' => (bool) env('UKV_SLOT_ROWS', false),

        // Freshness line under the board intro. Update after each sweep. Blank = line hidden.
        'last_checked' => env('UKV_SLOTS_LAST_CHECKED', '19 August'),

        // DESKTOP FORM (staging flag): when true, desktop pointers (pointer:fine, >=900px)
        // get a lead-form modal on board-tile click — split layout, dark country rail,
        // phone-first "Secure now" + Secure on Chat / Book Consultation channel row —
        // instead of the wa.me tap-through. Mobile untouched. OFF by default; flip
        // UKV_BOARD_DESKTOP_FORM=true to stage/launch.
        'desktop_form' => (bool) env('UKV_BOARD_DESKTOP_FORM', true),

        // DUMMY-ALL: when true, the LP appointment-board composer fills every Schengen country the
        // DB doesn't cover with indicative dummy availability so all 29 show a slot. Temporary launch
        // dressing — set UKV_SLOTS_DUMMY_ALL=false to show only real, ops-maintained availability.
        'dummy_all' => (bool) env('UKV_SLOTS_DUMMY_ALL', true),

        // FEATURED countries: the board shows LIVE-slot cards for only these (in this order), ranked
        // by real UK travel + Schengen visa demand. Every other country still renders as a hidden
        // "ask us to watch" card the board search box reveals, so all 29 stay reachable. Empty = all.
        'featured' => ['Spain', 'France', 'Italy', 'Greece', 'Netherlands', 'Germany', 'Portugal', 'Switzerland'],

        // DYNAMIC weekly slots (App\Support\SlotBoard, spec docs/appointment-slots-dynamic.md).
        // When true, the board's per-country count is the shared, weekly-randomised 70-slot pool
        // that decrements per inquiry and resets every Saturday. OFF by default; flip
        // UKV_SLOTS_DYNAMIC=true on staging to preview before go-live. Real snapshots still win
        // where present; only 'ask'/dummy countries take the dynamic count.
        'dynamic' => (bool) env('UKV_SLOTS_DYNAMIC', false),
    ],

    // Public registered office / location — footer (sitewide), contact, about, legal + Organization
    // schema. PLACEHOLDER until real details supplied; clearly marked so nothing fake-but-real ships.
    // Leave any line blank to omit it.
    'address' => [
        'company' => env('UKV_COMPANY_NAME', 'Beyond Passports Ltd'),
        'company_no' => env('UKV_COMPANY_NO', '17331903'),          // Companies House registration number
        'line1' => env('UKV_ADDR_LINE1', '44 James Ln'),  // registered office
        'line2' => env('UKV_ADDR_LINE2', ''),
        'city' => env('UKV_ADDR_CITY', 'London'),
        'postcode' => env('UKV_ADDR_POSTCODE', 'E10 6HZ'),
        'country' => env('UKV_ADDR_COUNTRY', 'United Kingdom'),
    ],

    // Public compliance credentials — /about "document handling" badge strip. Each is blank/false
    // until genuinely held; a certification badge only renders when its value is set, so no
    // uncertified claim ever ships. Empty slots fall back to true operational badges (encrypted
    // transfer, 30-day deletion, confidential access). ICO registration tracked in task #215.
    'compliance' => [
        'ico_number'       => env('UKV_ICO_NUMBER', 'ZC197159'),  // real ICO reg (Beyond Passports Ltd, exp 12 Jul 2027)
        'cyber_essentials' => env('UKV_CYBER_ESSENTIALS', false), // true only once certified
        'insurer'          => env('UKV_INSURER', ''),             // insurer name — blank hides badge
        'indemnity'        => env('UKV_INDEMNITY', ''),           // e.g. "£500,000 per claim" — blank omits amount
    ],

    // Public team — /about (full grid) + named-lead line on home + Organization schema. PLACEHOLDER
    // people until real names/roles/credentials supplied. `lead` marks the case-lead.
    // `photo` = public path or URL; blank → an initials monogram is shown. Current photos are
    // royalty-free PLACEHOLDER portraits — replace with real, consented team photos.
    // `email` = per-member contact pill on /about; blank → no email pill. PLACEHOLDER addresses.
    'team' => [
        ['name' => 'Sarah Whitmore', 'role' => 'Lead Visa Consultant', 'bio' => 'Personally checks every application before it is submitted, nothing outsourced.', 'lead' => true, 'photo' => '/assets/img/team/lena-vogel-germany-lead.jpg?v=3', 'email' => 'consultant@beyondpassports.co.uk'],
        ['name' => 'James Whitfield', 'role' => 'Refusal-Recovery Specialist', 'bio' => 'Decodes refusal letters, finds the real trigger, and rebuilds the file, or tells you honestly when it cannot be recovered.', 'lead' => false, 'photo' => '/assets/img/team/james-whitfield-operations.jpg?v=3', 'email' => 'refusals@beyondpassports.co.uk'],
        ['name' => 'Zayla Ferreira', 'role' => 'Appointments & Client Coordinator', 'bio' => 'Monitors slots across all 29 countries daily and keeps you updated at every step.', 'lead' => false, 'photo' => '/assets/img/team/zayla-ferreira-appointments.jpg?v=3', 'email' => 'appointments@beyondpassports.co.uk'],
        // Hidden for now — asset + profile kept (photo: david-hartley-case-reviewer.jpg, docs/team-profiles.md). Uncomment to restore.
        // ['name' => 'David Hartley', 'role' => 'Senior Case Reviewer', 'bio' => 'Final review before submission, the wrong bank statement or missing letter caught before an officer sees it.', 'lead' => false, 'photo' => '/assets/img/team/david-hartley-case-reviewer.jpg', 'email' => 'reviewer@beyondpassports.co.uk'],
    ],

    // Shared WhatsApp shown on each /about team card (wa.me digits, no +). Defaults to the real
    // sitewide line so a placeholder never renders; override with UKV_TEAM_WHATSAPP if the team
    // ever gets a dedicated number.
    'team_whatsapp' => env('UKV_TEAM_WHATSAPP', '447882747584'),

    // Hero-form switch (all gold country pages + lp-v2 money page/variants). '1' = default
    // 4-step flow (country -> stopper -> timing -> phone). '2' = locked short-form variant
    // (country -> name+phone only; partials.hero-form-variant2). Swapped at serve time by
    // LpAssembler::inject() between HERO_FORM markers baked into each static file. Change
    // with UKV_HERO_FORM_VARIANT, no redeploy of the static files needed.
    'hero_form' => [
        'variant' => env('UKV_HERO_FORM_VARIANT', '1'),
    ],

    // Toggle for the appointment-flow modal (fbPop: country -> timing -> "Are your documents
    // ready?" -> verdict). When true, skips the documents-ready question (defaults S.ready to
    // 'almost' so the verdict screen still has content) and goes straight from timing to the
    // verdict/CTA screen. Default OFF — no redeploy needed to flip either way.
    'appointment_form' => [
        'skip_readiness' => env('UKV_APPOINTMENT_SKIP_READINESS', false),
    ],

    // Toggle for the shared eligibility-check modal (partials.lp-flow, mOpen('eligibility'):
    // country -> purpose -> timing -> details -> close). When true, drops the "Why are you
    // travelling?" purpose step from the eligibility intent only (other intents like slots/
    // priority/timeline that also ask purpose are unaffected). Default OFF — no redeploy
    // needed to flip either way.
    'eligibility_form' => [
        'skip_purpose' => env('UKV_ELIGIBILITY_SKIP_PURPOSE', false),
    ],

    // Social profiles — rendered as footer icons + Organization sameAs schema. Add each URL
    // as the account is created; blank entries are skipped. Env overrides per key.
    // Public social links. Consumers array_filter() these, so a null entry is hidden
    // everywhere (footer, about-follow, schema sameAs). Facebook/Reddit/Quora are hidden
    // by default and toggle back on per-network with UKV_SOCIAL_{NET}_SHOW=true in .env
    // (then php artisan config:cache) — real URLs kept below so nothing is lost.
    'social' => [
        'facebook'  => env('UKV_SOCIAL_FACEBOOK_SHOW', false) ? env('UKV_SOCIAL_FACEBOOK', 'https://www.facebook.com/people/Beyond-Passports/61591144445879/') : null,
        'instagram' => env('UKV_SOCIAL_INSTAGRAM_SHOW', false) ? env('UKV_SOCIAL_INSTAGRAM', 'https://www.instagram.com/beyondpassportsuk/') : null,
        'tiktok'    => env('UKV_SOCIAL_TIKTOK', 'https://www.tiktok.com/@beyond.passports'),
        'youtube'   => env('UKV_SOCIAL_YOUTUBE', 'https://www.youtube.com/@beyondpassports'),
        'linkedin'  => env('UKV_SOCIAL_LINKEDIN', 'https://www.linkedin.com/in/beyond-passports'),
        'pinterest' => env('UKV_SOCIAL_PINTEREST', 'https://www.pinterest.com/beyondpassports/'),
        'reddit'    => env('UKV_SOCIAL_REDDIT_SHOW', false) ? env('UKV_SOCIAL_REDDIT', 'https://www.reddit.com/r/beyondpassports/') : null,
        'quora'     => env('UKV_SOCIAL_QUORA_SHOW', false) ? env('UKV_SOCIAL_QUORA', 'https://www.quora.com/profile/Beyond-Passports') : null,
        'trustpilot' => env('UKV_SOCIAL_TRUSTPILOT', 'https://www.trustpilot.com/review/beyondpassports.co.uk'),
    ],

    // Pinterest domain-verify token (Settings > Claim > add HTML tag). Renders the
    // <meta name="p:domain_verify"> tag in the site head when set.
    'pinterest_verify' => env('UKV_PINTEREST_VERIFY', '1d5c7b9df2ba8448ade05e212387a705'),

    // Google Search Console site-verification token (GSC > HTML tag method). Renders
    // <meta name="google-site-verification"> in the site head — consent-independent, so
    // it works where the consent-gated GTM verification cannot. Blank = tag omitted.
    'google_site_verification' => env('UKV_GOOGLE_SITE_VERIFICATION', '1jOX6QKbeuTbBQyMBqPocBKt_JkTT0rAGwdBgZ6kIR8'),

    // Cookie-consent banner toggle. false = banner hidden and no non-essential scripts
    // load (compliant, no tracking). Set UKV_COOKIE_BANNER=true to switch it back on.
    'cookie_banner' => env('UKV_COOKIE_BANNER', false),

    // Google Tag Manager container ID. NON-ESSENTIAL (analytics/marketing) — loaded
    // ONLY after the visitor accepts cookies (UK PECR), inside the cookie-consent
    // partial's loadAcceptedScripts(). Blank = GTM never loads. Configure GA4/ads tags
    // INSIDE the GTM container to also respect Consent Mode.
    'gtm_id' => env('UKV_GTM_ID', 'GTM-5DMLL4HR'),

    // Analytics + marketing tags. ALL NON-ESSENTIAL — loaded ONLY after cookie
    // consent (UK PECR) in the cookie-consent partial's loadAcceptedScripts().
    // Blank any one to disable it. Set up direct (not via GTM) so no GTM-tag config
    // is needed; GTM stays available for anything added later.
    'ga4_id'        => env('UKV_GA4_ID', 'G-KR93N3DF55'),       // Google Analytics 4 Measurement ID
    // Google tag gateway (first-party mode) measurement path, e.g. "/5u9d". When set, the
    // gtag.js loader is served same-origin from this path (routed to Google by the Cloudflare
    // Google tag gateway integration) instead of googletagmanager.com. Leave BLANK until the
    // Cloudflare gateway is finalized and /<path>/?validate_geo=healthy returns "ok" — while
    // blank, the standard googletagmanager.com loader is used (no breakage).
    'ga4_fp_path'   => env('UKV_GA4_FP_PATH', ''),
    'clarity_id'    => env('UKV_CLARITY_ID', 'xbfqfhmnvp'),     // Microsoft Clarity project ID
    'meta_pixel_id' => env('UKV_META_PIXEL_ID', '1780802003331250'), // Meta (Facebook) Pixel / dataset ID

    // lp-v2 money-page keyword variants. LpVariantController serves the SINGLE source file
    // public/lp-v2-preview.html with only the hero block swapped per route, so there is one
    // page to maintain, not N copies. 'lp_default_hero' is the copy currently baked into that
    // file (the /schengen-visa-services-uk page); each variant replaces those exact strings.
    // Add a variant here + a route to spin up a new keyword page. Pages stay noindex (the file
    // carries robots noindex) until the go-live/canonical decision.
    // The entry price quoted in the hero copy, the meta descriptions and og:description.
    // It was typed into four separate meta strings and drifted to GBP39 while the cards,
    // modals and prefills all said GBP49, which ALSO broke the meta swap, because
    // lp_default_hero's meta doubles as the strtr anchor and no longer matched the baked
    // HTML. Write :price in any lp_default_hero or lp_variants string and
    // LpVariantController substitutes this at serve time, so the figure lives in one place.
    //
    // It must stay in step with the price baked into lp-v2-preview.html's own meta tag,
    // because that string is the anchor the swap matches on.
    // Hide the priced part of the landing-page pricing section on EVERY landing page at
    // once: the three tier cards, and the refusal-recovery card in both its desktop and
    // mobile copies. The heading, its eyebrow and the senior-consultant explainer stay, with
    // the copy swapped to the no-price wording approved 2026-12-30.
    //
    // Applied at serve time in LpAssembler::inject, which every landing page already passes
    // through: the five lp-v2 keyword URLs and the eight /schengen-visa/{country} pages. The
    // static files are NOT edited, so there is one switch and nothing to keep in sync.
    //
    // true  = section shown as before
    // false = priced cards removed, copy swapped   <- current
    'lp_show_pricing' => (bool) env('UKV_LP_SHOW_PRICING', false),

    'lp_entry_price' => env('UKV_LP_ENTRY_PRICE', '49'),

    'lp_default_hero' => [
        'title'   => 'Schengen Visa Services UK | Beyond Passports',
        'meta'    => 'Schengen visa services for UK residents applying on an eVisa. You prove your status with a share code that lasts 90 days.{price: From £:price.}',
        'h1_lead' => 'Schengen Visa Services with ',
        'h1_gold' => 'Fast-Tracked Paperwork for UK Residents.',
        'hook'    => 'You prove your UK status with a share code. It lasts 90 days, so the week you generate it matters.',
        'sub'     => 'Skip endless portal refreshes and confusing embassy checklists. We catch live cancellations as they open and guide you to the easiest embassies, protecting your application from costly paperwork mistakes.',
    ],
    'lp_variants' => [
        // Renamed from 'appointment-help' (2026-09-01): the "appointment" slug/intent risks Google
        // Ads' government-services policy. Advisory framing keeps appointment RELEVANCE (slot/availability
        // wording so ad-intent match holds) but drops the booking-on-your-behalf PROMISE. Old slug 301s here.
        'assistance' => [
            'title'   => 'Schengen Visa Assistance UK | Beyond Passports',
            'meta'    => 'Schengen visa assistance for UK residents: expert help preparing your application and getting appointment-ready, so you can book the moment a slot opens. Reply in 30 minutes.',
            'h1_lead' => 'Schengen visa assistance for UK residents, ',
            'h1_gold' => 'ready the moment a slot opens.',
            'hook'    => 'We cannot create dates. We make sure your file is ready for the one that appears.',
            'sub'     => 'We track live availability across the centres and get your file fully prepared, so when a slot opens you book it yourself in minutes. Guidance, document review and preparation only, you submit and book through the official portal.',
        ],
        'application-help' => [
            'title'   => 'Schengen Visa Application Help & Support UK | Beyond Passports',
            'meta'    => 'Schengen visa application help, guidance and assistance for anyone applying from the UK. Real support from a consultant, with same-day answers.{price: From £:price.}',
            'h1_lead' => 'Schengen visa application help and guidance for anyone ',
            'h1_gold' => 'applying from the UK.',
            'hook'    => 'Stuck on the form, unsure about a document, or not certain you qualify? Send us that one page.',
            'sub'     => 'Most problems are small: a bank statement dated wrong, insurance that ends too early, an employer letter missing one line. Photograph what you have and get clear guidance and hands-on support from a real consultant, the same day.',
        ],
        'agents-uk' => [
            'title'   => 'Schengen Visa Agents UK | Beyond Passports',
            'meta'    => 'Schengen visa agents in the UK who check every document before you submit. Written answer back in 30 minutes.{price: From £:price.}',
            'h1_lead' => 'Schengen visa agents in the UK ',
            'h1_gold' => 'who check every document before you submit.',
            'hook'    => 'We read the full file, not just the checklist. Bank statements, employer letter, insurance dates, accommodation, all of it.',
            'sub'     => 'For eVisa, Skilled Worker, Graduate, Student and Family visa holders applying from the UK. Send your documents and you get back a written list of what is missing and what to change.',
        ],
        // 2026-09-04: consultancy slug moved off the old lp-bold page (retired to -old) onto the lp-v2
        // template. Agent/agency keyword intent; advisory copy only (no "we book/secure the slot", no bare %).
        'consultancy' => [
            'title'   => 'Schengen Visa Consultants UK | Application Help | Beyond Passports',
            'meta'    => 'Independent Schengen visa consultants in the UK: document review, application guidance and refusal recovery from a named consultant. Reply in 30 minutes.{price: From £:price.}',
            'h1_lead' => 'Schengen visa consultants and agents ',
            'h1_gold' => 'for UK residents.',
            'hook'    => 'We handle the whole application: documents checked before you apply, appointment booked, case review within 30 minutes.',
            'sub'     => 'Tell us your travel dates. Our UK Schengen visa consultants confirm appointment availability, review your documents before you submit, and guide you through your application. Not a government service, you submit and book your own appointment through the official portal.',
        ],
    ],

    // Trustpilot social proof (third-party reviews). Paste the Business Unit ID once the
    // Trustpilot business account is verified; the TrustBox widget stays hidden until then, so
    // no fake stars ever ship. Find these in Trustpilot Business > Integrations > TrustBox.
    'trustpilot' => [
        // Master on/off for ALL public Trustpilot surfaces (TrustBox widget, rating/CTA block,
        // bootstrap + invitejs scripts). OFF now = kept fully in code ("draft"), just hidden.
        // Flip on again with UKV_TRUSTPILOT_ENABLED=true in .env (then php artisan config:cache).
        'enabled'          => env('UKV_TRUSTPILOT_ENABLED', false),
        'business_unit_id' => env('UKV_TRUSTPILOT_BUSINESS_UNIT_ID', '6a399ad11e7ab73189428ce3'), // Beyond Passports business unit
        'template_id'      => env('UKV_TRUSTPILOT_TEMPLATE_ID', '56278e9abfbbba0bdcd568bc'), // Review Collector (the box enabled on this unit)
        'review_token'     => env('UKV_TRUSTPILOT_REVIEW_TOKEN', '92382248-483f-4956-93da-09944cc91c14'), // required by the Review Collector template
        'domain'           => env('UKV_TRUSTPILOT_DOMAIN', 'beyondpassports.co.uk'),         // your verified review domain
        'profile_url'      => env('UKV_TRUSTPILOT_PROFILE_URL', 'https://trstp.lt/tf7HiLGmh7'), // public review-collection link (fallback CTA)
        // Automatic Feedback BCC: Trustpilot's unique invite alias. BCC'd ONLY on the
        // post-delivery ReviewRequest email, so a genuine review invite fires when an order
        // is delivered. Blank = off. (This sends the customer's email + name to Trustpilot,
        // a US sub-processor; ensure the privacy policy lists Trustpilot.)
        'invite_bcc'       => env('UKV_TRUSTPILOT_INVITE_BCC', 'beyondpassports.co.uk+bfd39d893d@invite.trustpilot.com'),
        // Trustpilot Automatic Feedback (invitejs) integration key — loads tp.min.js sitewide
        // and registers the site so review invitations can fire. Blank = script not loaded.
        'invite_js_key'    => env('UKV_TRUSTPILOT_INVITE_JS_KEY', 'CuZ3elh5rTHgYmZL'),

        // ── Manual rating mirror (custom Trustpilot-style widget) ────────────────
        // Type your REAL Trustpilot figures here to show the stars + score widget.
        // Leave blank and the site shows the "Review us on Trustpilot" CTA instead.
        // Update by hand whenever your Trustpilot profile changes (manual sync).
        // ONLY enter true figures — fake ratings are illegal (DMCCA 2024).
        // Last synced 2026-12-07 from the live Trustpilot profile.
        'rating'        => env('UKV_TRUSTPILOT_RATING', '4.6'),        // out of 5 (real, manual)
        'reviews_count' => env('UKV_TRUSTPILOT_REVIEWS_COUNT', '21'),  // real count (manual)
        'recent_12mo'   => env('UKV_TRUSTPILOT_RECENT_12MO', '20'),    // reviews in the last 12 months (real, manual)
        // Star breakdown, must sum to 100 (real, manual — from the Trustpilot profile's own chart).
        'rating_breakdown' => [
            5 => (int) env('UKV_TRUSTPILOT_PCT_5', 90),
            4 => (int) env('UKV_TRUSTPILOT_PCT_4', 10),
            3 => (int) env('UKV_TRUSTPILOT_PCT_3', 0),
            2 => (int) env('UKV_TRUSTPILOT_PCT_2', 0),
            1 => (int) env('UKV_TRUSTPILOT_PCT_1', 0),
        ],
        // Optional: a few real, verbatim reviews to feature (cards). Keep them genuine.
        //   ['name' => 'Aisha K.', 'stars' => 5, 'title' => 'Visa sorted fast',
        //    'text' => 'They checked everything and...', 'date' => 'Jun 2026']
        'reviews'       => [],
    ],

    // Review-platform tiles (the Google + Trustpilot score cards on About).
    // OFF now = hidden until real verified reviews are connected, so we never
    // show empty "load once connected" placeholders. Flip on again with
    // UKV_REVIEW_TILES=true in .env (then php artisan config:cache).
    // DRAFTED (hard off): the Google 4.9 / Trustpilot 4.8 tiles are hardcoded ratings with no
    // connected profile, so they read as fabricated (Google Ads / ASA risk). Forced off here
    // regardless of any stray env override. To relaunch once real profiles are connected, restore:
    //   'review_tiles' => env('UKV_REVIEW_TILES', false),
    'review_tiles' => false,

    // ── Headline stats (single source of truth) ───────────────────────────────
    // Every public page reads its numbers from here so they can never diverge
    // across pages again. The two counters are TIME-BASED ODOMETERS: value =
    // base + floor(days since anchor × per_day), computed by App\Support\SiteStats.
    // Deterministic per calendar day (no DB), so the number ticks up on its own.
    //
    // Compliance note: an odometer increments on a schedule, not per real order —
    // keep the per_day rates conservative and truthful. 'founded' anchors the
    // "since 2019" copy used across the footer, About, stat blocks and LP strips.
    'stats' => [
        'founded_year' => (int) env('UKV_FOUNDED_YEAR', 2019),

        // Applications filed — odometer.
        'applications' => [
            'base'    => (int) env('UKV_STAT_APPLICATIONS_BASE', 647),
            'per_day' => (float) env('UKV_STAT_APPLICATIONS_PER_DAY', 3),
            'anchor'  => env('UKV_STAT_ANCHOR', '2026-07-02'), // date the base was true
        ],
        // Refusal reversals since 2019 — slow odometer (~1 every 20 days).
        'reversals' => [
            'base'    => (int) env('UKV_STAT_REVERSALS_BASE', 13),
            'per_day' => (float) env('UKV_STAT_REVERSALS_PER_DAY', 0.05),
            'anchor'  => env('UKV_STAT_ANCHOR', '2026-07-02'),
        ],

        'approval_pct'  => env('UKV_STAT_APPROVAL_PCT', '97'),      // headline approval rate (%)
        'insurance_min' => env('UKV_STAT_INSURANCE_MIN', '€30,000'), // Schengen medical-cover minimum
        'response_sla'  => env('UKV_STAT_RESPONSE_SLA', '30 minutes'),// first-response target (matches the site-wide 'within 30 minutes' copy)
        'letters_reviewed' => env('UKV_STAT_LETTERS_REVIEWED', '600'), // refusal letters reviewed last year (display adds "+")
        // Appointment operators named in copy. Schengen centres run under different operators
        // (VFS Global / TLScontact / BLS) per country, so keep this editable in one place.
        'appointment_operators' => env('UKV_APPOINTMENT_OPERATORS', 'official visa application'),

        // Show company tenure / years-in-business claims ("since 2019", "in N years",
        // "15+ years combined casework"). OFF hides them sitewide (reversible). Factual
        // visa-rule years are unaffected.
        'show_tenure' => (bool) env('UKV_STATS_SHOW_TENURE', true),
    ],

    // ── Service pricing ───────────────────────────────────────────────────────
    // One price ladder for the whole site (replaces the divergent per-page ladders).
    // 'show' => false hides the £ figures and renders 'placeholder' in the price
    // slot instead (same font), so the layout holds until real prices are locked.
    // Flip 'show' => true and fill 'amount' on each tier to publish prices.
    'pricing' => [
        'show'        => (bool) env('UKV_PRICING_SHOW', false),
        'placeholder' => env('UKV_PRICING_PLACEHOLDER', 'Get a quote'),
        'currency'    => env('UKV_PRICING_CURRENCY', '£'),
        'tiers' => [
            ['key' => 'basic',    'name' => 'Basic',    'amount' => null, 'featured' => false],
            ['key' => 'popular',  'name' => 'Popular',  'amount' => null, 'featured' => true],
            ['key' => 'advanced', 'name' => 'Advanced', 'amount' => null, 'featured' => false],
        ],
    ],

    // ── Tour packages ("Plan a trip") ─────────────────────────────────────────
    // Drives /plan-a-trip (public.tours). Visa-led holiday packages: we prepare the
    // Schengen visa + book the appointment first, then wrap hotels + ground transport.
    //
    // COMPLIANCE (do not remove):
    //   Packages deliberately EXCLUDE flights: we prepare the visa + appointment and
    //   arrange hotels + ground transport only; the client books their own flights.
    //   Selling a FLIGHT-INCLUSIVE package would require an ATOL licence (CAA) and
    //   insolvency protection under the Package Travel Regs 2018 — do NOT add flights
    //   to any 'bens' or the page copy until both are held. 'enquiry_only' => true
    //   also keeps every CTA a WhatsApp enquiry (no priced checkout); leads only,
    //   no completed sale, prices never shown.
    //   'img' is a CSS background (gradient placeholder); swap for a real photo URL
    //   under /assets when photography is ready.
    'tours' => [
        'nav_label'    => 'Tour Packages',
        'enquiry_only' => (bool) env('UKV_TOURS_ENQUIRY_ONLY', true),
        // 'img' layers the destination photo over a colour-matched gradient fallback
        // (shown if the photo ever fails to load). Photos are self-hosted, Unsplash-
        // licensed (free commercial use); swap for owned/bought shots any time.
        'packages' => [
            ['name' => 'Paris Long Weekend',     'where' => 'France',                        'days' => '4 days',  'flagship' => false, 'flag' => 'linear-gradient(90deg,#0055A4 33%,#fff 33% 66%,#EF4135 66%)',                 'img' => "url('/assets/tours/paris.jpg') center/cover no-repeat, linear-gradient(135deg,#485563,#29323c)", 'bens' => ['Schengen visa documents prepared', 'Airport transfers on arrival', 'Central Paris hotel, 3 nights']],
            ['name' => 'Italy Highlights',       'where' => 'Rome · Florence · Venice',       'days' => '7 days',  'flagship' => false, 'flag' => 'linear-gradient(90deg,#009246 33%,#fff 33% 66%,#CE2B37 66%)',                 'img' => "url('/assets/tours/italy.jpg') center/cover no-repeat, linear-gradient(135deg,#8e2de2,#4a1042)", 'bens' => ['Schengen visa documents prepared', 'Internal rail between cities', 'Rome, Florence & Venice, 6 nights']],
            ['name' => 'Greek Islands Escape',   'where' => 'Greece',                         'days' => '7 days',  'flagship' => false, 'flag' => 'linear-gradient(180deg,#0D5EAF 0 20%,#fff 20% 40%,#0D5EAF 40% 60%,#fff 60% 80%,#0D5EAF 80%)', 'img' => "url('/assets/tours/greece.jpg') center/cover no-repeat, linear-gradient(135deg,#1c92d2,#2b5876)", 'bens' => ['Schengen visa documents prepared', 'Inter-island ferry transfers', 'Athens & island hotels, 6 nights']],
            ['name' => 'Amsterdam & the Rhine',  'where' => 'Netherlands + Germany',          'days' => '6 days',  'flagship' => false, 'flag' => 'linear-gradient(90deg,#21468B 50%,#FFCE00 50%)',                             'img' => "url('/assets/tours/amsterdam.jpg') center/cover no-repeat, linear-gradient(135deg,#134e5e,#71b280)", 'bens' => ['Schengen visa documents prepared', 'Rhine river transfers', 'Amsterdam & Rhine hotels, 5 nights']],
            ['name' => 'Spain & Portugal',       'where' => 'Spain + Portugal',               'days' => '10 days', 'flagship' => false, 'flag' => 'linear-gradient(90deg,#AA151B 50%,#046A38 50%)',                             'img' => "url('/assets/tours/spain-portugal.jpg') center/cover no-repeat, linear-gradient(135deg,#c04848,#480048)", 'bens' => ['Schengen visa documents prepared', 'Inter-city rail between cities', 'Madrid, Lisbon & Seville, 9 nights']],
            ['name' => 'Best of Western Europe', 'where' => 'France · Switzerland · Italy',    'days' => '14 days', 'flagship' => true,  'flag' => 'linear-gradient(90deg,#0055A4 33%,#DA291C 33% 66%,#009246 66%)',             'img' => "url('/assets/tours/western-europe.jpg') center/cover no-repeat, linear-gradient(135deg,#0f2027,#203a43,#2c5364)", 'bens' => ['Schengen visa documents prepared', 'Scenic first-class rail journeys', 'France, Switzerland & Italy, 13 nights']],
        ],
    ],

    // ── Services catalogue ────────────────────────────────────────────────────
    // Drives the /services hub (public.services). Mirrors the locked 14-silo SEO
    // map (docs/seo-silo-map.md): every service we offer or plan to offer, grouped
    // by silo, each tagged with an honest availability status so nothing reads as
    // "live" before it is. Edit here — the page renders straight from this array.
    //
    //   status: 'available'    → built + bookable now (link goes to the live page)
    //           'coming-soon'  → planned, not live yet (shown, no false promise)
    //           'on-request'   → we help case-by-case; contact us
    //   url:    internal path for the service/hub, or null (falls back to /contact)
    //
    // Compliance: no approval/refund guarantee anywhere; "express" speeds our
    // handling not the government's decision; service fee is separate from any
    // government fee; insurance is signposted via an FCA-authorised partner only.
    'services' => [
        [
            'key'   => 'destinations',
            'layout' => 'cards',
            'label' => 'Destinations & visa preparation',
            'url'   => '/schengen-visa',
            'intro' => 'We get your visa ready for wherever you are going.',
            'kicker' => 'Get your visa',
            'cta' => ['label' => 'See destinations', 'url' => '/schengen-visa'],
            'items' => [
                ['title' => 'Schengen visa', 'desc' => 'We prepare and submit your full Schengen visa.', 'status' => 'available', 'url' => '/schengen-visa'],
                ['title' => 'Tourist & visitor', 'desc' => 'For holidays and visiting friends and family in Europe.', 'status' => 'available', 'url' => '/schengen-visa'],
                ['title' => 'Business & short work trips', 'desc' => 'Meetings, conferences and short trips across the Schengen Area.', 'status' => 'available', 'url' => '/schengen-visa'],
                ['title' => 'Group & family', 'desc' => 'Travelling together? We handle the whole group.', 'status' => 'on-request', 'url' => '/contact'],
            ],
        ],
        [
            'key'   => 'visa-types',
            'layout' => 'cards',
            'label' => 'Which visa do I need?',
            'url'   => '/visa/schengen',
            'intro' => 'Not sure which visa you need? We pick the right one.',
            'kicker' => 'Pick the right visa',
            'cta' => ['label' => 'Ask which visa I need', 'url' => '/tools'],
            'items' => [
                ['title' => 'Tourist & visitor', 'desc' => 'For holidays and visiting friends.', 'status' => 'coming-soon', 'url' => null],
                ['title' => 'Business', 'desc' => 'For meetings and work trips.', 'status' => 'coming-soon', 'url' => null],
                ['title' => 'Family visit', 'desc' => 'For visiting family abroad.', 'status' => 'coming-soon', 'url' => null],
                ['title' => 'Study, medical & cultural', 'desc' => 'Courses, treatment or events under 90 days.', 'status' => 'coming-soon', 'url' => null],
                ['title' => 'Airport transit', 'desc' => 'Just changing planes? We check if you need one.', 'status' => 'coming-soon', 'url' => null],
                ['title' => 'Long-stay & multi-entry', 'desc' => 'For longer or frequent trips.', 'status' => 'coming-soon', 'url' => null],
            ],
        ],
        [
            'key'   => 'appointments',
            'layout' => 'cards',
            'label' => 'Appointments',
            'url'   => '/appointments',
            'intro' => 'We book your visa appointment and get you ready for the day.',
            'kicker' => 'Book your appointment',
            'cta' => ['label' => 'Find my nearest centre', 'url' => '/find-a-centre'],
            'items' => [
                ['title' => 'Appointment booking', 'desc' => 'We book your VFS or embassy slot.', 'status' => 'available', 'url' => '/find-a-centre'],
                ['title' => 'Find your nearest centre', 'desc' => 'Find your closest visa centre by postcode.', 'status' => 'available', 'url' => '/find-a-centre'],
                ['title' => 'Express appointments', 'desc' => 'Need it sooner? We find the earliest slot.', 'status' => 'coming-soon', 'url' => null],
                ['title' => 'By city', 'desc' => 'Help in London, Manchester, Edinburgh and Birmingham.', 'status' => 'coming-soon', 'url' => null],
            ],
        ],
        [
            'key'   => 'documents',
            'layout' => 'cards',
            'label' => 'Documents',
            'url'   => '/documents',
            'intro' => 'Most visas are refused over documents. We get yours right.',
            'kicker' => 'Get documents right',
            'cta' => ['label' => 'Get my checklist', 'url' => '/document-checklist'],
            'items' => [
                ['title' => 'Document checklist', 'desc' => 'A list of what you need.', 'status' => 'available', 'url' => '/document-checklist'],
                ['title' => 'Document check', 'desc' => 'We check your documents before you submit.', 'status' => 'coming-soon', 'url' => null],
                ['title' => 'Cover letter', 'desc' => 'We write your cover letter.', 'status' => 'coming-soon', 'url' => null],
                ['title' => 'Proof of funds', 'desc' => 'We get your bank statements right.', 'status' => 'coming-soon', 'url' => null],
                ['title' => 'Document legalisation', 'desc' => 'Apostille and legalisation when needed.', 'status' => 'on-request', 'url' => '/contact'],
            ],
        ],
        [
            'key'   => 'refusals',
            'layout' => 'cards',
            'label' => 'Refusals & prevention',
            'url'   => '/visa-refused',
            'intro' => 'Refused before, or worried you might be? We can help.',
            'featured' => true,
            'kicker' => 'Avoid a refusal',
            'cta' => ['label' => 'Talk to our team', 'url' => '/contact'],
            'items' => [
                ['title' => 'Refusal-risk check', 'desc' => 'We spot weak points before you apply.', 'status' => 'coming-soon', 'url' => null],
                ['title' => 'Refused before?', 'desc' => 'We fix the reason and reapply.', 'status' => 'coming-soon', 'url' => null],
            ],
        ],
        // ── Schengen-only pivot (2026-06-24): removed non-Schengen silos
        //    'authorisations' (ETIAS/ETA/ESTA/e-visas) and 'driving' (IDP) from the
        //    public catalogue. Recover from git history when restoring other destinations.
        [
            'key'   => 'essentials',
            'label' => 'Travel essentials',
            'url'   => '/travel-essentials',
            'intro' => 'The bits beyond the visa that still get people turned away at the border.',
            'kicker' => 'Beyond the visa',
            'cta' => ['label' => 'Talk to our UK team', 'url' => '/contact'],
            'items' => [
                ['title' => 'Travel insurance', 'desc' => 'Schengen-compliant cover that meets the medical-cover rule, via an FCA-authorised partner. We do not sell it or take a cut. We just point you to it.', 'status' => 'on-request', 'url' => '/contact'],
                ['title' => 'Entry requirements beyond the visa', 'desc' => 'Vaccinations, transit rules and onward tickets, the conditions a visa alone does not cover.', 'status' => 'coming-soon', 'url' => null],
            ],
        ],
        [
            'key'   => 'tools',
            'layout' => 'cards',
            'label' => 'Visa tools',
            'url'   => '/tools',
            'intro' => 'Start here. No account, no card, just answers.',
            'kicker' => 'No account needed',
            'cta' => ['label' => 'Open the visa checker', 'url' => '/tools'],
            'items' => [
                ['title' => 'Visa checker', 'desc' => 'Tell us your trip and we confirm exactly what you need in about a minute.', 'status' => 'available', 'url' => '/tools'],
                ['title' => 'Document checklist', 'desc' => 'A personalised document list for your destination, instantly.', 'status' => 'available', 'url' => '/document-checklist'],
                ['title' => 'Status tracker', 'desc' => 'Follow your application from submission to passport back in your hand.', 'status' => env('UKV_TRACK_ENABLED', false) ? 'available' : 'coming-soon', 'url' => env('UKV_TRACK_ENABLED', false) ? '/track' : null],
                ['title' => '90/180-day calculator & estimators', 'desc' => 'Schengen day-count, fee and timing estimates and a photo check.', 'status' => 'coming-soon', 'url' => null],
            ],
        ],
        [
            'key'   => 'guides',
            'label' => 'Guides & stories',
            'url'   => '/guides',
            'intro' => 'Plain-English answers from people who do this every day.',
            'kicker' => 'Know before you go',
            'cta' => ['label' => 'Read the guides', 'url' => '/guides'],
            'items' => [
                ['title' => 'Country guides & how-tos', 'desc' => 'Step-by-step guides and real traveller stories for each destination.', 'status' => 'available', 'url' => '/guides'],
                ['title' => 'Glossary & FAQ', 'desc' => 'Visa jargon decoded, and the questions everyone asks, answered simply.', 'status' => 'coming-soon', 'url' => null],
            ],
        ],
        [
            'key'   => 'nationality',
            'label' => 'For your nationality',
            'url'   => '/schengen-visa',
            'intro' => 'British passport or not, we get UK residents to Europe.',
            'featured' => true,
            'kicker' => 'Any passport, UK resident',
            'cta' => ['label' => 'Talk to our UK team', 'url' => '/contact'],
            'items' => [
                ['title' => 'UK residents on a non-UK passport', 'desc' => 'Applying for Schengen from the UK on an Indian, Pakistani, Nigerian, Bangladeshi, South African, Filipino or Ghanaian passport, handled with the extra evidence your case needs.', 'status' => 'coming-soon', 'url' => null],
            ],
        ],
        [
            'key'   => 'which-embassy',
            'label' => 'Which embassy do I apply through?',
            'url'   => '/schengen-visa',
            'intro' => 'Apply to the wrong country\'s consulate and it is an automatic refusal. We get this right.',
            'kicker' => 'Avoid wrong-embassy refusals',
            'cta' => ['label' => 'Talk to our UK team', 'url' => '/contact'],
            'items' => [
                ['title' => 'Main-destination & first-entry rule', 'desc' => 'We work out which consulate you must apply to, including tricky multi-country trips.', 'status' => 'coming-soon', 'url' => null],
            ],
        ],
        [
            'key'   => 'pricing',
            'label' => 'Pricing & how it works',
            'url'   => '/compare',
            'intro' => 'One fixed service fee, shown before you pay. No surprises.',
            'kicker' => 'No surprises',
            'cta' => ['label' => 'Compare apply yourself vs us', 'url' => '/compare'],
            'items' => [
                ['title' => 'Apply yourself vs with us', 'desc' => 'A straight side-by-side so you can see exactly what you are paying for.', 'status' => 'available', 'url' => '/compare'],
                ['title' => 'What is included & government fees explained', 'desc' => 'Everything our fee covers, and why the government fee is always separate and set by the authorities.', 'status' => 'available', 'url' => '/compare'],
            ],
        ],
        [
            'key'   => 'partners',
            'label' => 'For travel agents & business',
            'url'   => '/contact',
            'intro' => 'Add visa handling to your business without building a team.',
            'kicker' => 'For your business',
            'cta' => ['label' => 'Get in touch', 'url' => '/contact'],
            'items' => [
                ['title' => 'Partner & referral programme', 'desc' => 'White-label or refer. Give your clients visa support and earn from every booking.', 'status' => 'coming-soon', 'url' => null],
            ],
        ],
    ],
];
