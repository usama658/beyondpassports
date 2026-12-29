{{--
  Appointment hub, Czechia. STAGING: served at /staging/schengen-appointments-uk/czechia
  with X-Robots-Tag: noindex, nofollow (see routes/web.php). The URL carries the
  /staging prefix deliberately so nobody mistakes it for the production path.

  Integrated rather than standalone: the topbar, header, nav, footer, favicons,
  ukv.css and the Outfit font faces all come from layouts.public, so the
  standalone copy of each has been removed. Section styling is pushed into the
  head below; it was authored against ukv.css and expects its custom properties.

  Built from the Croatia hub, then cut down rather than filled in, because this
  is the first ONE-CENTRE country in twenty-one. VFS runs a single UK centre for
  Czechia and it is London. Verified against VFS's own centre list, not taken
  from the plan: Manchester handles sixteen other countries and Edinburgh nearly
  all of them, and neither takes this one.

  That broke two inherited answers outright rather than merely making them
  inaccurate. "I'm in Scotland: which centre do I use?" has no Scottish answer
  here, and "Can I switch from Edinburgh to Manchester?" is not a question that
  exists. Both were rewritten rather than retuned, which is the opposite of the
  usual sweep problem: normally the inherited prose is wrong but plausible, here
  it was describing choices that do not exist at all.

  The third card is the Czech Consulate General in Manchester and it is RED. It
  is a real career consulate with a Consul General, which is precisely why a
  northern applicant would assume it takes visa applications, and its own site
  sends short-stay applicants to VFS London. "You will be turned away outright"
  is the reserved meaning of that flag and it is literally true, the same reading
  used for Norway's Manchester card. It carries no rating on purpose: a score
  would invite comparison with the cards above it when the message is do not go.

  A LIVE DATA BUG was found while building this. The operator row said
  "London/Manchester/Edinburgh" and there was no PER_COUNTRY entry, so the
  seeder fell through to the default three cities and we were holding bookable
  nodes for two centres that do not accept Czech applications. Adding the
  CENTRES block retires both through the stand-down path.

  The real answer for anyone far from London is NOT a regional centre, because
  there isn't one. It is VFS's paid On Demand Mobile Biometrics, where staff
  travel to you, GBP175 per applicant. That belongs on the page as the genuine
  mitigation rather than buried, since otherwise the honest summary of this
  country is "travel to London or don't go".

  Every Croatia specific was stripped deliberately: 8.3% and 18.5%, the 1,236
  decisions, the EUR33/EUR36 split fee, Neum and the Pelje&scaron;ac Bridge,
  the Jamstveno pismo, CroVisa, the EUR130 appeal and the EUR18.58 deposit.

  The refusal rate doubled year on year, 1.9% to 4.0%, and that is stated
  plainly with the absolute numbers next to it: 65 refusals became 105 on a
  2,634 sample. Doubling sounds like a policy shift and forty extra refusals is
  not one. Saying both is more useful than choosing which to lead with.

  The Prague gateway trap replaces the Neum ribbon. Nearly all direct UK flights
  land in Prague, and rail onward to Dresden, Vienna, Krak&oacute;w or
  Bratislava is often faster and cheaper than flying. That makes it very easy to
  book an itinerary where Czechia is NOT the main destination while assuming it
  is.

  Cancellation terms: none published, and none invented. The page says to read
  the payment screen, same as every other country where this was not findable.
--}}
@extends('layouts.public')

@section('title', 'Find the Earliest Czechia Appointments | Schengen Visa from UK')
@section('description', "Czechia has one UK visa centre and it is London. No Manchester, no Edinburgh. Here is how to book it, from £49.")
@section('ogImage', asset('assets/img/destinations/czechia.jpg'))
@section('ogImageAlt', "Crowds on Charles Bridge over the Vltava, with the Old Town Bridge Tower and Prague's spires behind")

@push('head')
{{-- The section CSS below is fenced (see the directive on the next line):
     it holds 53 CSS at-rules and one keyframes block.
     Blade leaves unregistered directives alone, but a future custom directive
     named after a CSS at-rule would silently rewrite this stylesheet. The CSS
     contains no Blade echoes, so fencing it costs nothing. --}}
@verbatim
<style>
.pendingTag{display:inline-flex;align-items:center;gap:5px;font:700 9.5px var(--mono);letter-spacing:.05em;text-transform:uppercase;color:#8a6a1f;background:#FCF3DC;border:1px solid #ecd9a0;border-radius:999px;padding:3px 9px;margin-left:8px;vertical-align:middle}

/* ===== Landing targets for inbound deep links: #appt-hero (the Refusal hub's
   L5 link) and #slot-release (the Application hub's L2 link). .site-head is
   sticky and only 90% opaque - 65px tall on desktop, 55px below 900px - so
   without this offset the section eyebrow lands underneath it and is smeared
   rather than hidden. Verified with elementFromPoint at the eyebrow. ===== */
#appt-hero,#slot-release{scroll-margin-top:86px}
@media(max-width:900px){#appt-hero,#slot-release{scroll-margin-top:76px}}
/* Mobile seam tightening lives at the very END of this sheet - see
   "MOBILE SEAM TIGHTENING" there. It has to be last to beat the per-section
   <=640px blocks, which set padding with a shorthand. */

/* ===== Hero (locked: E2) ===== */
/* ===== Breadcrumb (locked: "B4 - navy mono strip"). A thin dark rule between
   the header and the hero, set in the mono face in small caps so it reads as a
   path rather than prose. Same at every width - the trail never wraps to two
   lines; below ~420px it scrolls sideways instead. ===== */
/* .bcrumb now lives in ukv.css, shared with partials/breadcrumbs.blade.php. */

/* padding-top:0 kills the site's generic 72px section spacing so the ribbon
   sits flush under the breadcrumb; the hero's own .body keeps its 44px. */
.apt-hero-c{background:var(--white);padding-top:0;padding-bottom:0}
/* Announcement ribbon (locked: "R2 - mint band, navy text"). Light so it does
   not stack a second dark bar under the navy breadcrumb; the teal marker is a
   ::before so the markup stays a single element. */
/* The copy lives in a single .rbtxt span so flex can't split the text node and
   its <b> into separate items (that wrapped into ragged columns at phone
   width). Marker and text are then two clean flex items: the star stays on the
   first line and wrapped lines align under each other, not under the star. */
.ribbon{background:#E2F1EE;color:var(--navy);padding:10px 24px;
  display:flex;align-items:flex-start;justify-content:center;gap:9px;
  text-align:left;font:600 12.5px/1.45 var(--body)}
/* Megaphone, as an SVG rather than a text glyph (a character would be placed
   by font metrics and would shift on a fallback face). Its path's bounding box
   centres on (11, 12.51), so the translate(1 -0.51) lands it exactly on the
   (12,12) centre of the viewBox - and therefore on the centre of the circle. */
.ribbon::before{content:'';flex:none;width:19px;height:19px;border-radius:50%;
  background:#1F6E63 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cg transform='translate(1 -0.51)'%3E%3Cpath fill='%23fff' d='M19 5.2v13.6c0 .9-1 1.3-1.6.7L13 15.3H9.6l1 4.2c.2.7-.4 1.3-1 1.3H7.9c-.5 0-.9-.3-1-.8l-1.1-4.7H5c-1.1 0-2-.9-2-2v-2.6c0-1.1.9-2 2-2h8l4.4-4.2c.6-.6 1.6-.2 1.6.7Z'/%3E%3C/g%3E%3C/svg%3E") center / 11px 11px no-repeat}
.ribbon b{color:#0F4A61;font-weight:700;text-decoration:underline;text-underline-offset:2px}
.apt-hero-c .body{padding:44px 0 0}
.apt-hero-c .body .wrap{padding-left:0;padding-right:0}
.apt-hero-c .eyebrow{color:var(--cta)}
.apt-hero-c h1{font-size:clamp(26px,3.4vw,38px);font-weight:800;letter-spacing:-.03em;color:var(--navy);line-height:1.1;margin:14px 0 10px;max-width:20ch}
.apt-hero-c h1 em{font-style:normal;color:var(--cta)}
.apt-hero-c .lede{font-size:15px;line-height:1.6;color:#46505a;max-width:44ch;margin:0 0 20px}
/* ===== Hero cross-link to the Application hub (locked: "X5 - question-mark
   badge row"), placed under the CTA row. Holds a constant height at every
   breakpoint because the question and the action are already on two lines. */
.xhero{display:inline-flex;align-items:flex-start;gap:10px;margin:0;text-decoration:none;max-width:44ch}
.xhero .ic{flex:none;width:20px;height:20px;border-radius:50%;background:#E2F1EE;color:#1F6E63;
  display:flex;align-items:center;justify-content:center;font:900 11px var(--body);margin-top:1px}
.xhero .q{display:block;font:600 12px var(--body);color:var(--muted);margin-bottom:2px}
.xhero .a{display:block;font:800 13px var(--body);color:var(--cta)}
.xhero:hover .a{text-decoration:underline}
@media(max-width:640px){.xhero .q{font-size:11.5px}.xhero .a{font-size:12.5px}}
.heroCtas{display:flex;align-items:center;flex-wrap:wrap;gap:12px 18px;margin-bottom:20px}
.heroCtaSecondary{display:flex;align-items:center;gap:8px;font:700 13.5px var(--body);color:var(--navy);text-decoration:none}
.heroCtaSecondary svg{width:21px;height:21px;flex:none}
.heroTopGrid{display:grid;grid-template-columns:1fr 540px;gap:50px;align-items:center;position:relative;margin-bottom:24px}
@media(max-width:900px){.heroTopGrid{grid-template-columns:1fr}.heroTopGrid > *{min-width:0}}
.hero-graphic{position:relative;margin:0 auto;justify-self:center;width:420px;max-width:100%}
@media(max-width:900px){.hero-graphic{width:100%;max-width:420px}}
.hero-svg{display:block;width:100%;height:auto}
.hero-rect-img{display:none;width:100%;object-fit:cover}
.heroPillFF2{position:absolute;left:0;bottom:4%;display:inline-flex;align-items:center;gap:13px;background:#fff;padding:10px 20px;border-radius:14px;box-shadow:var(--lift-2);z-index:2}
.heroPillFF2 .ringwrap{width:40px;height:40px;border-radius:50%;border:2px solid var(--cta);padding:2px;flex:none}
.heroPillFF2 .ringwrap img{width:100%;height:100%;border-radius:9999px;object-fit:cover;display:block}
.heroPillFF2 .txt b{display:block;font-size:13.5px;font-weight:800;color:var(--navy)}
.heroPillFF2 .txt span{font-size:11px;color:var(--muted)}
.formrow{display:flex;gap:10px;row-gap:28px;flex-wrap:wrap;align-items:flex-end;background:var(--white);border:1.5px solid var(--paper-edge);border-radius:16px;padding:16px 16px 30px;box-shadow:var(--lift-1);margin-bottom:20px}

/* ===== Dedicated TABLET hero design (641-900px): "T1 - text left + photo card
   right, with the T7 centred form". Keeps the desktop's two-column top half on
   white (navy type, no scrim) with the blob SVG swapped for a clean rounded
   photo card carrying the pill; the form below is the T7 treatment - a card
   capped at 640px and centred, three fields on one row with the CTA full width
   beneath. ===== */
@media(min-width:641px) and (max-width:900px){
  .apt-hero-c .body{padding:26px 0 0}
  .heroTopGrid{grid-template-columns:minmax(0,1fr) 300px;gap:28px;align-items:center;
    margin-bottom:0;padding:0 24px}
  .apt-hero-c h1{font-size:28px;max-width:none}
  .apt-hero-c .lede{max-width:none}
  .hero-graphic{position:relative;width:100%;max-width:100%;margin:0;justify-self:stretch;
    height:216px;border-radius:20px;overflow:hidden}
  .hero-svg{display:none}
  .hero-rect-img{display:block;position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
  .heroPillFF2{position:absolute;left:12px;bottom:12px;right:auto;top:auto;z-index:2;padding:7px 13px}
  .heroPillFF2 .ringwrap{width:30px;height:30px}
  /* T7 form: centred card, fields in a row, CTA full width under. Scoped to
     .apt-hero-c so it outranks the generic <=900px stacking rule further down
     the stylesheet. */
  /* same 24px side gutter as the grid above and the stat strip below */
  .apt-hero-c .formrow{max-width:none;margin:22px 24px 20px;
    flex-direction:row;flex-wrap:wrap;align-items:flex-end;gap:10px;row-gap:14px;padding:16px}
  .apt-hero-c .formrow .fieldc{flex:1 1 150px;min-width:132px;width:auto}
  .apt-hero-c .formrow > .btn{flex:0 0 100%;width:100%;text-align:center;margin-left:0}
  .statstrip{padding:0 24px}
}

/* ===== Dedicated MOBILE hero design (<=640px): "M5 - boarding-pass card,
   with the M6 stat mosaic". The whole hero becomes one ticket on a grey
   ground: photo stub on top (pill in its corner), copy in the middle, then a
   punched perforation line separating the form stub below it. The three stat
   cards follow as a 2 + 1 mosaic rather than a side-scroller. ===== */
@media(max-width:640px){
  .apt-hero-c{background:#F4F6FA}
  /* R2 at phone width: full-bleed mint band, square corners, left-aligned so
     the wrapped lines read cleanly */
  .ribbon{border-radius:0;margin:0;padding:10px 20px;justify-content:flex-start}
  .apt-hero-c .body{padding:14px 0 0}
  .apt-hero-c .body .wrap{padding-left:16px;padding-right:16px}
  /* top half of the pass */
  .heroTopGrid{position:relative;grid-template-columns:1fr;gap:0;margin-bottom:0;
    background:#fff;border-radius:20px 20px 0 0}
  .hero-graphic{order:-1;position:relative;width:100%;max-width:100%;margin:0;
    height:148px;border-radius:20px 20px 0 0;overflow:hidden}
  .hero-svg{display:none}
  .hero-rect-img{display:block;position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
  .heroPillFF2{position:absolute;left:12px;bottom:12px;right:auto;top:auto;z-index:2;padding:6px 12px}
  .heroPillFF2 .ringwrap{width:28px;height:28px}
  .heroTopGrid > div:first-child{padding:16px 18px 14px}
  .apt-hero-c h1{font-size:21px;max-width:none;margin:10px 0 10px}
  .apt-hero-c .lede{max-width:none;margin-bottom:14px}
  /* bottom stub: perforation + the two punched notches that sit on it */
  .apt-hero-c .formrow{position:relative;background:#fff;border:0;border-radius:0 0 20px 20px;
    margin:0 0 16px;padding:18px;box-shadow:none;
    flex-direction:column;align-items:stretch;gap:14px}
  .apt-hero-c .formrow::before{content:'';position:absolute;top:0;left:14px;right:14px;
    border-top:2px dashed var(--paper-edge)}
  .apt-hero-c .formrow::after{content:'';position:absolute;top:-10px;left:-10px;
    width:20px;height:20px;border-radius:50%;background:#F4F6FA;z-index:2}
  .heroTopGrid::after{content:'';position:absolute;bottom:-10px;right:-10px;
    width:20px;height:20px;border-radius:50%;background:#F4F6FA;z-index:2}
  .apt-hero-c .formrow .fieldc{width:100%;min-width:0}
  .apt-hero-c .formrow > .btn{width:100%;text-align:center;margin-left:0}
  /* M6 stat mosaic: two across, the third spanning both. Overrides the locked
     "DD - swipeable carousel" rules further down (which force display:flex,
     a horizontal scroller and flex:0 0 100% cards). */
  .apt-hero-c .statstrip{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));
    gap:9px;overflow-x:visible;padding:0;scroll-snap-type:none}
  .apt-hero-c .statstrip .statcard{flex:none;scroll-snap-align:none}
  .apt-hero-c .statstrip .statcard:last-child{grid-column:1/-1}
  .apt-hero-c .statDots{display:none}
}

@keyframes hrsFill{from{stroke-dashoffset:94}to{stroke-dashoffset:0}}
.hubRedirectStrip{display:flex;align-items:center;gap:14px;background:#f6f9fb;border:1.5px solid var(--paper-edge);border-radius:14px;padding:12px 16px;margin:-6px 0 20px}
.hubRedirectStrip[hidden]{display:none}
.hrs-ring{width:40px;height:40px;position:relative;flex:none}
.hrs-ring svg{transform:rotate(-90deg)}
.hrs-ring circle{fill:none;stroke-width:5}
.hrs-ring .bg{stroke:var(--paper-edge)}
.hrs-ring .fg{stroke:var(--cta);stroke-linecap:round;stroke-dasharray:94;stroke-dashoffset:94}
.hrs-ring .fg.go{animation:hrsFill 3s linear forwards}
.hrs-wac{position:absolute;inset:0;display:flex;align-items:center;justify-content:center}
.hrs-disc{width:24px;height:24px;border-radius:50%;background:#25D366;display:flex;align-items:center;justify-content:center}
.hrs-txt{flex:1;min-width:0}
.hrs-txt b{display:block;font:800 13.5px var(--body);color:var(--navy)}
.hrs-txt span{font-size:11.5px;color:var(--muted)}
.hrs-btn{flex:none;display:inline-flex;align-items:center;gap:6px;background:var(--cta);color:#fff;font:700 12.5px var(--body);padding:9px 16px;border-radius:999px;text-decoration:none}
.fieldc{flex:1;min-width:140px;display:flex;flex-direction:column;gap:6px;position:relative}
@media(max-width:900px){
  .formrow{flex-direction:column;align-items:stretch}
  .formrow .fieldc{width:100%;min-width:0}
  .formrow > .btn{width:100%}
}
.fieldc label{font:700 11px var(--mono);letter-spacing:.06em;text-transform:uppercase;color:var(--muted)}
.fieldc select{font:600 13.5px var(--body);padding:10px 11px;border-radius:10px;border:1.5px solid var(--paper-edge);color:var(--ink);background:#fff}
.formrow .btn{flex:none}
.statstrip{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
@media(max-width:700px){.statstrip{grid-template-columns:1fr}}
.statcard{background:var(--navy);border-radius:13px;padding:15px 16px}
/* ===== Mobile stat-strip (locked: "DD - swipeable carousel", refined). Below
   640px the three stat cards become a full-width, one-at-a-time, auto-playing
   carousel with visible side gutters (not flush to the screen edge) and dot
   indicators, instead of a stacked list. Autoplay pauses while the visitor is
   touching/dragging it and resumes a couple seconds after release. ===== */
@media(max-width:640px){
  .statstrip{display:flex;grid-template-columns:unset;overflow-x:auto;scroll-snap-type:x mandatory;gap:12px;padding:4px 20px;-webkit-overflow-scrolling:touch;scrollbar-width:none}
  .statstrip::-webkit-scrollbar{display:none}
  .statcard{flex:0 0 100%;scroll-snap-align:center}
}
.statDots{display:none;justify-content:center;gap:6px;margin-top:10px}
@media(max-width:640px){.statDots{display:flex}}
.statDots span{width:6px;height:6px;border-radius:50%;background:var(--paper-edge);transition:background .2s}
.statDots span.on{background:var(--cta)}
.statcard .k{font:700 10.5px var(--mono);letter-spacing:.06em;text-transform:uppercase;color:var(--soft);display:block;margin-bottom:6px}
.statcard .v{font-size:12.5px;line-height:1.45;color:rgba(255,255,255,.85);margin:0}
.statcard .v b{color:#fff}

.barwrap{margin-top:22px;position:relative;min-height:92px;overflow:hidden;background:var(--navy)}
.barcontent{position:relative;z-index:2;display:flex;align-items:center;min-height:92px;gap:14px}
.barcontent .side{display:flex;align-items:center;gap:14px}
.barcontent .side.right{margin-left:auto}
.barcontent .n{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:26px;font-weight:900;margin-right:2px}
.barcontent .t{font-size:12px;line-height:1.35}
.barcontent .t b{color:inherit}
.barcontent .btn{margin-left:10px;padding:9px 16px;font-size:12.5px}
.bar-e2 .barcontent.wrap{padding-left:0;padding-right:0}
/* V1 — circular ring around the slot-count number. Fill % is set live in JS
   from the same countdown value driving "until today's pool refreshes" —
   not a fixed number — so the ring tracks how far through today's period
   we are (--pct custom property, updated every tick alongside the timer text). */
.slotring{--pct:0%;--ring-c:var(--stamp);position:relative;width:52px;height:52px;border-radius:50%;background:conic-gradient(var(--ring-c) 0% var(--pct), rgba(255,255,255,.18) var(--pct) 100%);display:flex;align-items:center;justify-content:center;flex:none;transition:background .6s linear}
.slotring::after{content:'';position:absolute;inset:4px;border-radius:50%;background:var(--navy)}
.slotring span{position:relative;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:20px;font-weight:900;color:#fff;z-index:1}
.bar-e2 svg{position:absolute;top:0;left:0;height:100%;width:62%}
.bar-e2 svg path{transition:fill .6s linear}
.bar-e2 .side.left{color:var(--navy)}
.bar-e2 .side.right{color:#fff}
.bar-e2 .side.right .n{color:#79CFC2}
.miniDisc{display:block;font-size:10.5px;font-weight:400;line-height:1.4;color:#3a6a62;max-width:230px;padding-left:14px;border-left:1px solid rgba(22,34,46,.14)}
.slotTiles{display:none}

/* ===== Dedicated TABLET slot-availability bar (641-900px): "T6 - three-cell
   instrument row". One flat navy strip divided into three hairline-separated
   compartments: the live ring + label, the full disclaimer, then the countdown
   and CTA. No blob, no mint, no trend tiles at this width. Scoped with
   :not(.v4a) so none of it reaches the Section 9 consultant bar, which shares
   the .bar-e2 class. ===== */
@media(min-width:641px) and (max-width:900px){
  .barwrap.bar-e2:not(.v4a){background:var(--navy);margin-top:22px;overflow:hidden;min-height:auto}
  .bar-e2:not(.v4a) > svg{display:none}
  .bar-e2:not(.v4a) .wrap.barcontent{background:none;border-radius:0;min-height:84px;
    padding:0;gap:0;display:flex;align-items:stretch}
  .bar-e2:not(.v4a) .side.left{flex:1;min-width:0;display:flex;align-items:center;gap:0;padding:0;color:#fff}
  .bar-e2:not(.v4a) .slotring{margin:0 14px 0 22px;width:48px;height:48px}
  .bar-e2:not(.v4a) .slotring span{font-size:18px}
  .bar-e2:not(.v4a) .side.left .t{flex:none;padding-right:22px;white-space:nowrap;color:rgba(255,255,255,.8)}
  .bar-e2:not(.v4a) .side.left .t b{color:#fff}
  .bar-e2:not(.v4a) .miniDisc{flex:1;min-width:0;max-width:none;display:flex;align-items:center;
    padding:14px 22px;border-left:1px solid rgba(255,255,255,.14);color:rgba(255,255,255,.45)}
  .bar-e2:not(.v4a) .side.right{flex:none;margin-left:0;display:flex;align-items:center;gap:12px;
    padding:14px 22px;border-left:1px solid rgba(255,255,255,.14)}
  .bar-e2:not(.v4a) .side.right .n{color:#79CFC2;font-size:14px;white-space:nowrap}
  .bar-e2:not(.v4a) .side.right > .t{font-size:10.5px;color:rgba(255,255,255,.55);line-height:1.3;white-space:nowrap}
  .bar-e2:not(.v4a) .barcontent .btn{margin-left:0;white-space:nowrap}
  .slotTiles{display:none}
}

/* ===== Dedicated MOBILE slot-availability bar (<=640px): "M4 - inset dashboard
   card". The bar lifts off the page as a rounded navy card on a grey band:
   ring + label on top, then the two trend tiles with the countdown joining them
   as a third tile, then the full disclaimer and a full-width CTA. Both .side
   wrappers are unwrapped with display:contents so their children can be placed
   on one grid; the countdown's clock glyph is hidden visually only (the text
   stays in the DOM, and #resetTimer keeps updating). ===== */
@media(max-width:640px){
  .barwrap.bar-e2:not(.v4a){background:var(--navy);min-height:auto;margin-top:22px;margin-bottom:0;
    overflow:visible;box-shadow:none;border-radius:0;padding:0}
  .bar-e2:not(.v4a) > svg{display:none}
  .bar-e2:not(.v4a) .wrap.barcontent{background:var(--navy);border-radius:0;min-height:auto;
    padding:16px 20px 18px;gap:0;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));
    grid-template-areas:"ring label label" "tiles tiles cd" "tiles tiles cdlab" "disc disc disc" "cta cta cta";
    column-gap:9px;row-gap:0;align-items:start}
  .bar-e2:not(.v4a) .side.left,.bar-e2:not(.v4a) .side.right{display:contents}
  .bar-e2:not(.v4a) .slotring{grid-area:ring;width:52px;height:52px}
  .bar-e2:not(.v4a) .side.left .t{grid-area:label;align-self:center;padding-left:14px;
    font-size:12px;color:rgba(255,255,255,.8)}
  .bar-e2:not(.v4a) .side.left .t b{color:#fff}
  .bar-e2:not(.v4a) .miniDisc{grid-area:disc;display:block;max-width:none;padding-left:0;
    border-left:0;color:rgba(255,255,255,.5);margin-top:12px}
  .slotTiles{grid-area:tiles;display:flex;gap:9px;margin-top:14px}
  .slotTile{flex:1;background:rgba(255,255,255,.06);border-radius:10px;padding:9px 10px;text-align:center;
    display:flex;flex-direction:column;justify-content:center}
  .slotTile b{display:block;font:800 15px ui-monospace,SFMono-Regular,Menlo,monospace;color:#fff}
  .slotTile span{font-size:9px;color:#9fb3bd;text-transform:uppercase;letter-spacing:.03em}
  /* countdown styled as the third tile: value cell + caption cell, one box */
  .bar-e2:not(.v4a) .side.right .n{grid-area:cd;margin:14px 0 0;background:rgba(255,255,255,.06);
    border-radius:10px 10px 0 0;padding:9px 8px 2px;text-align:center;font-size:0}
  .bar-e2:not(.v4a) .side.right .n b{font:800 13px ui-monospace,SFMono-Regular,Menlo,monospace;color:#79CFC2}
  .bar-e2:not(.v4a) .side.right > .t{grid-area:cdlab;background:rgba(255,255,255,.06);
    border-radius:0 0 10px 10px;padding:0 8px 9px;text-align:center;
    font-size:9px;line-height:1.25;color:#9fb3bd;text-transform:uppercase;letter-spacing:.03em}
  .bar-e2:not(.v4a) .barcontent .btn{grid-area:cta;width:100%;text-align:center;margin:12px 0 0}
}

/* ===== Sticky slot-strip (locked: "D - Frosted-glass premium strip"). Reappears, pinned just
   below the site header, while scrolling UP through sections below the hero's slot-availability
   bar. Hidden while scrolling down and hidden near the top where the full bar is visible.
   Constrained to the same max-width/side-padding as the rest of the page content (not a
   full-bleed overlay) so it reads as part of the layout, not a banner slapped on top of it.
   Shares the same dynamic green/amber/red colour + live count as the hero bar via
   window.setSlotAvailability(). ===== */
.stickyCapsule-wrap{position:fixed;top:65px;left:0;right:0;z-index:40;background:linear-gradient(135deg, rgba(13,30,42,.85), rgba(13,30,42,.64));backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);box-shadow:0 10px 26px rgba(13,30,42,.22);border-bottom:1px solid rgba(255,255,255,.1);transform:translateY(calc(-100% - 65px));transition:transform .32s cubic-bezier(.2,.8,.2,1);will-change:transform}
.stickyCapsule-wrap.show{transform:translateY(0)}
.stickyCapsule-inner{max-width:1160px;margin:0 auto;padding:0 24px}
.stickyCapsule{display:flex;align-items:center;gap:12px;padding:10px 0}
.stickyCapsule .ring{--pct:70%;--ring-c:var(--stamp);position:relative;width:32px;height:32px;border-radius:50%;background:conic-gradient(var(--ring-c) 0% var(--pct), rgba(255,255,255,.22) var(--pct) 100%);display:flex;align-items:center;justify-content:center;flex:none;transition:background .6s linear}
.stickyCapsule .ring::after{content:'';position:absolute;inset:3px;border-radius:50%;background:rgba(13,30,42,.92)}
.stickyCapsule .ring span{position:relative;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:13px;font-weight:900;color:#fff;z-index:1}
.stickyCapsule .txt{color:#fff;font:700 12.5px var(--body);line-height:1.3}
.stickyCapsule .txt small{display:block;font-weight:500;color:rgba(255,255,255,.6);font-size:11px}
.stickyCapsule .ctd{margin-left:auto;color:#8fe0bd;font:800 13px ui-monospace,SFMono-Regular,Menlo,monospace;white-space:nowrap}
.stickyCapsule .btn{flex:none;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.3);color:#fff;font:700 12.5px var(--body);padding:8px 16px;border-radius:999px;text-decoration:none;white-space:nowrap;backdrop-filter:blur(4px);margin-left:10px}
@media(max-width:640px){.stickyCapsule .ctd{display:none}}

/* ===== Section 2 (locked: heading-left + N3 cards, F5 rail + narrow glass CTA) ===== */
.sec2{background:var(--white);padding:52px 0}
.sec2 .wrap{max-width:1160px}
.sec2 .eyebrow{color:var(--cta)}
.sec2 h2{font-size:clamp(20px,2.4vw,26px);font-weight:800;letter-spacing:-.03em;color:var(--navy);line-height:1.2;margin:10px 0 8px}
.sec2 .lede{font-size:13.5px;line-height:1.6;color:#46505a;margin:0}

.pagegridN3{display:grid;grid-template-columns:320px 1fr;gap:28px;align-items:start;margin-bottom:34px}
@media(max-width:900px){.pagegridN3{grid-template-columns:1fr;gap:20px}}

.colLeftN3{display:flex;flex-direction:column}
.colLeftN3 .btn{margin-top:20px;align-self:flex-start}

.centregridN3{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
@media(max-width:1100px){.centregridN3{grid-template-columns:repeat(2,1fr)}}
@media(max-width:900px){.centregridN3{grid-template-columns:repeat(3,1fr)}}
@media(max-width:680px){.centregridN3{grid-template-columns:1fr}}
.cardN3{background:#fff;border:1.5px solid var(--paper-edge);border-radius:16px;padding:18px 20px;box-shadow:var(--lift-1)}
.cardN3 .cn{font-size:15px;font-weight:800;color:var(--navy);margin:0 0 4px}
.cardN3 .addr{font-size:12.5px;color:var(--muted);line-height:1.5;margin:0 0 10px}
/* ===== Centre hours + Google rating (locked: "CH5 - rating right of the
   name, hours beneath"). The rating is pulled out of the text flow onto the
   name row so the meta line is one line per card at every width: the longest
   string (Manchester, 8:30am-5:30pm + 2.29 + 2,164 reviews) wrapped and left
   an orphan when hours and rating shared a line. Edinburgh has no published
   rating anywhere, so it reads "No score" rather than a made-up number, and
   deliberately not "pending", which would promise a figure that may never
   exist - do not fill that in without a source. ===== */
.cardN3 .cnrow{display:flex;align-items:baseline;justify-content:space-between;gap:10px;margin:0 0 2px}
.cardN3 .cnrow .cn{margin:0}
.cardN3 .cnrow .rate{flex:none;font:800 12px var(--body);color:var(--navy);white-space:nowrap}
.cardN3 .cnrow .rate .st{color:#B8860B}
.cardN3 .cnrow .rate small{font-weight:600;color:var(--muted);font-size:10px}
.cardN3 .cnrow .rate.none{font:700 9.5px var(--mono);letter-spacing:.05em;text-transform:uppercase;color:var(--muted)}
.cardN3 .chrs{font:600 11.5px var(--body);color:var(--muted);margin:0 0 8px}
@media(max-width:900px){.cardN3 .cnrow .rate{font-size:11px}.cardN3 .chrs{font-size:10.5px}}
.covrowN3{display:flex;gap:9px;margin-bottom:12px}
.covrowN3 .ic{width:24px;height:24px;border-radius:7px;background:rgba(21,94,122,.1);color:var(--cta);display:flex;align-items:center;justify-content:center;font-size:12px;flex:none}
.cardN3.gotcha .covrowN3 .ic{background:rgba(201,81,46,.12);color:#C9512E}
.covrowN3 .txt{font-size:12px;line-height:1.5}
.covrowN3 .txt b{color:var(--navy);display:block;font-size:11px;font-weight:700;margin-bottom:1px}
.covrowN3 .txt span{color:var(--muted)}
.cardN3 .note{font-size:11.5px;line-height:1.5;color:#1F6E63;font-weight:600;border-top:1px solid var(--paper-edge);padding-top:10px}
.cardN3.gotcha .note{color:#C9512E}

.railrowF5{display:grid;grid-template-columns:1fr 130px;gap:20px;align-items:center}
@media(max-width:900px){.railrowF5{grid-template-columns:1fr}}

.stepsrailF5{display:flex;gap:0;overflow-x:auto;padding-bottom:6px}
.stepF5{flex:0 0 auto;width:160px;position:relative;padding:0 10px}
.stepF5:not(:last-child)::after{content:'';position:absolute;top:19px;right:-6px;width:calc(100% - 22px);height:2px;background:repeating-linear-gradient(90deg,var(--paper-edge) 0 6px,transparent 6px 10px)}
.stepF5 .sq{width:38px;height:38px;border-radius:11px;background:var(--navy);color:#fff;display:flex;align-items:center;justify-content:center;font:800 13px var(--mono);margin-bottom:10px;position:relative;z-index:2}
.stepF5 .st{font-size:12.5px;font-weight:700;color:var(--navy);margin:0 0 4px}
.stepF5 .sd{font-size:11px;line-height:1.4;color:var(--muted)}

/* Q2 — frosted-glass CTA beside the steps rail, narrow (180px) so it sits
   level with the rail instead of towering over it */
/* X1 — site soft panel (same tone as Section 3's sidebar), real team photo,
   WhatsApp green used only as a small presence-dot accent */
.ctaQ2{background:#F4F6FA;border-radius:14px;padding:12px 10px;text-align:center}
.ctaQ2 .av{position:relative;width:40px;height:40px;border-radius:50%;margin:0 auto 7px;overflow:hidden}
.ctaQ2 .av img{width:100%;height:100%;object-fit:cover;display:block}
.ctaQ2 .av::after{content:'';position:absolute;right:0;bottom:1px;width:9px;height:9px;border-radius:50%;background:#25D366;border:2px solid #F4F6FA}
.ctaQ2 .status{font:700 7.5px var(--mono);color:var(--stamp-text);text-transform:uppercase;letter-spacing:.03em;line-height:1.3;margin:0 0 3px}
.ctaQ2 .ti{font-size:10.5px;font-weight:800;color:var(--navy);line-height:1.2;margin:0 0 8px}
.ctaQ2 .btn{display:block;width:100%;margin:0;padding:7px 4px;font-size:10.5px;white-space:nowrap;text-align:center}
.ctaQ2 .fine{font-size:8px;color:var(--muted);margin-top:6px}
.railHeadT4{display:none}

/* ===== Dedicated TABLET Section 2 (641-900px): "T4 - vertical centre stack +
   combined navy process rail". Two real columns instead of the usual
   stack-everything-at-900px behaviour: left column takes the intro + all 3
   cardN3 cards full-width stacked; a dark navy rail on the right holds the
   connected vertical step timeline with the consultant CTA anchored at its
   base. pagegridN3/railrowF5 become display:contents so their children lay
   out as one 2-col grid on .sec2 .wrap; markup/IDs unchanged throughout. ===== */
@media(min-width:641px) and (max-width:900px){
  .sec2 .wrap{display:flex;align-items:stretch;gap:24px}
  .pagegridN3{display:flex;flex-direction:column;flex:1;min-width:0;gap:20px;margin-bottom:0}
  .colLeftN3 .btn{margin-bottom:0}
  .centregridN3{display:flex;flex-direction:column;gap:12px}
  .railrowF5{display:flex;flex-direction:column;flex:none;width:300px;background:var(--navy);padding:22px;gap:0;border-radius:18px}
  .railHeadT4{display:block;font:700 10.5px var(--mono);letter-spacing:.05em;text-transform:uppercase;color:#79CFC2;margin:0 0 14px}
  .stepsrailF5{flex:none;display:flex;flex-direction:column;overflow:visible;padding:0;gap:0}
  .stepF5{width:auto;flex:none;position:relative;padding:0 0 18px 26px}
  .stepF5:last-child{padding-bottom:0}
  .stepF5::before{content:'';position:absolute;left:10px;top:22px;bottom:0;width:1.5px;background:rgba(255,255,255,.18)}
  .stepF5:last-child::before{display:none}
  .stepF5:not(:last-child)::after{display:none}
  .stepF5 .sq{position:absolute;left:0;top:0;width:22px;height:22px;border-radius:7px;background:rgba(255,255,255,.12);font-size:10px;margin-bottom:0}
  .stepF5 .st{font-size:11.5px;color:#fff}
  .stepF5 .sd{font-size:10px;color:#9fb3bd}
  /* T4 preview's consultant card is a horizontal row (avatar | name+fine |
     button), not the desktop's centred vertical stack. */
  .ctaQ2{background:rgba(255,255,255,.08);margin-top:auto;text-align:left;padding:12px 14px;border-radius:14px;
         display:grid;grid-template-columns:auto minmax(0,1fr) auto;grid-template-areas:"av ti btn" "av fine btn";
         column-gap:10px;align-items:center}
  .ctaQ2 .av{grid-area:av;margin:0;width:36px;height:36px}
  .ctaQ2 .av::after{border-color:#273a49}
  .ctaQ2 .status{display:none}
  .ctaQ2 .ti{grid-area:ti;color:#fff;font-size:11px;margin:0;align-self:end}
  .ctaQ2 .fine{grid-area:fine;color:#9fb3bd;font-size:8.5px;margin:0;align-self:start}
  .ctaQ2 .btn{grid-area:btn;width:auto;font-size:10.5px;padding:8px 12px}
  /* Compact the centre cards so the stack reads as tight rows like the
     preview, instead of three tall blocks. */
  .cardN3{padding:12px 14px}
  .cardN3 .cn{font-size:13px;margin:0 0 2px}
  .cardN3 .addr{font-size:11px;margin:0 0 7px}
  .covrowN3{gap:8px;margin-bottom:8px}
  .covrowN3 .ic{width:20px;height:20px;border-radius:6px;font-size:10px}
  .covrowN3 .txt{font-size:11px}
  .covrowN3 .txt b{font-size:10.5px}
  .cardN3 .note{font-size:10.5px;padding-top:7px}
  .pendingTag{font-size:8px;padding:2px 7px;margin-left:5px}
}
.s2TabsM2{display:none}
.s2TrackM2{display:none}

/* ===== Dedicated MOBILE Section 2 (<=640px): "M2 - segmented tab switcher +
   slim progress tracker". One centre card at a time behind pill tabs instead
   of a stacked 3-card grid; the step rail becomes a slim progress bar plus
   only the active step's detail. Reuses the real cardN3 cards and STEPS
   data untouched - markup/IDs unchanged, this only restyles + adds a small
   mobile-only tab/tracker layer driven by the existing JS. ===== */
@media(max-width:640px){
  .centregridN3{display:block}
  .cardN3.m2hidden{display:none}
  .s2TabsM2{display:flex;background:#F4F6FA;border-radius:12px;padding:4px;gap:4px;margin-bottom:14px}
  .s2TabsM2 .tab{flex:1;text-align:center;font:700 11.5px var(--body);color:var(--muted);padding:9px 4px;border-radius:9px;cursor:pointer;border:none;background:none}
  .s2TabsM2 .tab.on{background:#fff;color:var(--navy);box-shadow:var(--lift-1)}
  .s2TabsM2 .tab.on.gotcha{color:#C9512E}
  .stepsrailF5{display:none}
  .s2TrackM2{display:block;margin-top:20px}
  .s2TrackM2 .lbl{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:8px}
  .s2TrackM2 .lbl b{font:700 11px var(--mono);letter-spacing:.05em;text-transform:uppercase;color:var(--navy)}
  .s2TrackM2 .lbl span{font-size:10.5px;color:var(--muted)}
  .s2segsM2{display:flex;gap:4px;margin-bottom:14px}
  .s2segsM2 i{flex:1;height:5px;border-radius:3px;background:var(--paper-edge);font-style:normal}
  .s2segsM2 i.on{background:var(--cta)}
  .s2nowM2{background:#F4F6FA;border-radius:13px;padding:13px 15px}
  .s2nowM2 .st{font-size:13px;font-weight:800;color:var(--navy);margin:0 0 3px}
  .s2nowM2 .sd{font-size:11px;line-height:1.5;color:var(--muted);margin:0}
  /* Sarah block: navy card, avatar left spanning the three text lines, CTA
     full width beneath (ported from the M2 preview). */
  .ctaQ2{background:var(--navy);border-radius:14px;padding:14px;margin-top:16px;text-align:left;
    display:grid;grid-template-columns:auto minmax(0,1fr);
    grid-template-areas:"av status" "av ti" "av fine" "btn btn";
    column-gap:12px;row-gap:3px;align-items:center}
  .ctaQ2 .av{grid-area:av;align-self:center;width:46px;height:46px;margin:0;border:2px solid var(--cta)}
  .ctaQ2 .av::after{border-color:var(--navy);width:11px;height:11px}
  .ctaQ2 .status{display:block;grid-area:status;align-self:end;margin:0;
    font:700 10px var(--mono);letter-spacing:.05em;text-transform:uppercase;color:#79CFC2}
  .ctaQ2 .ti{grid-area:ti;margin:0;font-size:14px;color:#fff}
  .ctaQ2 .fine{grid-area:fine;align-self:start;margin:0;font-size:10.5px;color:rgba(255,255,255,.55)}
  .ctaQ2 .btn{grid-area:btn;display:block;width:100%;text-align:center;
    margin:11px 0 0;padding:11px 14px;font-size:13px;white-space:normal}
}

/* ===== Section 3 (locked: HH6 card-behind-card stack, real photos) ===== */
.sec3{background:var(--white);padding:52px 0 0}
.sec3 .eyebrow{color:var(--cta)}
.sec3 h2{font-size:clamp(20px,2.4vw,26px);font-weight:800;letter-spacing:-.03em;color:var(--navy);line-height:1.2;margin:10px 0 8px}
.sec3 .lede{font-size:13.5px;line-height:1.6;color:#46505a;margin:0 0 20px}
.sec3 .wrap{max-width:1160px}

.pagegridHH6{display:grid;grid-template-columns:360px 1fr;gap:24px;align-items:start}
@media(max-width:900px){.pagegridHH6{grid-template-columns:1fr}}

.colLeftHH6{display:flex;flex-direction:column}

.sidebarBase{position:sticky;top:84px;background:#F4F6FA;border-radius:16px;padding:20px}
@media(max-width:900px){.sidebarBase{position:static}}
.sidebarBase .sbRow{display:flex;align-items:center;gap:18px}
@media(max-width:480px){.sidebarBase .sbRow{flex-direction:column;align-items:stretch}}
.sidebarBase .ringwrap{position:relative;width:88px;height:88px;flex:none}
.sidebarBase .ringwrap svg{transform:rotate(-90deg)}
.sidebarBase .ringwrap .pct{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-weight:900;font-size:18px;color:var(--cta)}
.sidebarBase .ringcol{flex:none;text-align:center}
.sidebarBase .lab{text-align:center;font-size:11.5px;color:var(--muted);margin-top:8px;max-width:88px}
.sidebarBase .catcol{flex:1;min-width:0}
.sidebarBase .catrow{margin-bottom:10px}
.sidebarBase .catrow:last-child{margin-bottom:0}
.sidebarBase .catrow .nm{display:flex;justify-content:space-between;font:700 11.5px var(--body);color:var(--navy);margin-bottom:5px}
.sidebarBase .catrow .nm span{color:var(--muted);font-weight:600}
.sidebarBase .catrow .track{height:6px;border-radius:4px;background:#e3e8ef;overflow:hidden}
.sidebarBase .catrow .fill{height:100%;background:var(--cta);border-radius:4px;transition:width .3s}
#labMirrorHH6{display:none}

.sliderBase{position:relative;min-width:0;padding-top:6px;align-self:center}
.navBase{display:flex;align-items:center;justify-content:center;gap:14px;margin-top:18px}
.navBase button{width:36px;height:36px;border-radius:50%;border:1.5px solid var(--paper-edge);background:#fff;color:var(--navy);cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;flex:none}
.dotsBase{display:flex;gap:7px;flex-wrap:wrap;justify-content:center;max-width:220px}
.dotsBase span{width:8px;height:8px;border-radius:50%;background:var(--paper-edge);cursor:pointer}
.dotsBase span.on{background:var(--cta);width:18px;border-radius:4px;transition:width .25s,background .25s}
.autoHintHH{text-align:center;font:600 11px var(--body);color:var(--muted);margin-top:4px;opacity:.55;transition:opacity .2s}
.sliderBase:hover .autoHintHH{opacity:1}

/* ===== Cross-link to the refusals page (locked: "XD3 - amber risk strip").
   Deliberately sits in .sliderBase under the deck, NOT in .sidebarBase: that
   card collapses to a single flex row at <=900px and is physically moved in
   the DOM at <=640px, so anything added inside it inflates the mobile bottom
   sheet. Here the strip is full width at every breakpoint and touches
   nothing that was already locked. It is a sibling OF #stackWrapHH6, not a
   child: the deck script puts a translateX on that wrapper to centre the card
   fan, which would drag the strip ~69px left on desktop. */
.xd3{display:flex;align-items:flex-start;gap:11px;margin-top:16px;padding:13px 15px;
  background:#FEF6E7;border-radius:12px;text-decoration:none}
.xd3 .ic{flex:none;width:18px;height:18px;margin-top:1px}
.xd3 .tx{font:600 12.5px/1.5 var(--body);color:#5A4320}
.xd3 b{display:block;font-weight:800;color:var(--navy);margin-bottom:2px}
.xd3:hover .tx{text-decoration:underline}
@media(max-width:640px){.xd3{padding:12px 13px;margin-top:14px}.xd3 .tx{font-size:11.5px}}

.itemBase{cursor:pointer}
.placeholderTag{position:absolute;font:700 7.5px var(--mono);text-transform:uppercase;letter-spacing:.04em;color:#fff;background:rgba(0,0,0,.4);border-radius:999px;padding:2px 7px;z-index:3}

.cardFF1{position:relative;border-radius:22px;overflow:hidden;width:100%;max-width:150px;aspect-ratio:9/19.5;box-shadow:0 14px 30px -18px rgba(11,31,46,.35)}
.cardFF1 .slide{position:absolute;inset:0;opacity:0;transition:opacity 1s ease;width:100%;height:100%;object-fit:cover}
.cardFF1 .slide.on{opacity:1}
.cardFF1 .scrim{position:absolute;inset:0;background:linear-gradient(0deg,rgba(6,16,24,.9) 0%,rgba(6,16,24,.3) 40%,transparent 62%);z-index:2}
.cardFF1 .placeholderTag{top:9px;left:9px;z-index:4}
.cardFF1 .chk{position:absolute;top:9px;right:9px;width:20px;height:20px;border-radius:50%;background:rgba(255,255,255,.18);border:1.5px solid rgba(255,255,255,.5);display:flex;align-items:center;justify-content:center;font-size:10px;color:#fff;z-index:4}
.cardFF1.done .chk{background:#1F6E63;border-color:#1F6E63}
.cardFF1 .body{position:absolute;left:0;right:0;bottom:0;padding:12px 11px;z-index:3}
.cardFF1 .body b{display:block;font-size:11.5px;font-weight:800;color:#fff;margin-bottom:4px;line-height:1.3}
.cardFF1.done .body b{text-decoration:line-through;opacity:.7}
.cardFF1 .body span.sd{font-size:9.5px;line-height:1.45;color:rgba(255,255,255,.75);display:block}

#stackWrapHH6{width:100%}
.viewportHH6{position:relative;width:100%;height:300px;overflow:visible}
.trackHH6{position:relative;width:100%;height:100%}
/* real site's own ukv.css forces *{transition:none!important} under
   prefers-reduced-motion:reduce (sitewide a11y rule) — overridden here with
   a more specific !important so the deck's JS-driven transitions still run */
.trackHH6 .cardFF1{transition:transform .45s cubic-bezier(.22,.61,.36,1),opacity .4s ease,filter .4s ease,box-shadow .4s ease !important}
.trackHH6 .cardFF1{position:absolute;top:50%;left:50%;width:132px;will-change:transform,opacity,filter}

/* ===== Dedicated TABLET Section 3 (641-900px): "T1 - compact top summary bar +
   full-width fan deck". The sidebar flattens into one horizontal bar (ring,
   category bars, CTA all in a row) instead of the default stacked column;
   the literal deck sits full-width underneath at a slightly smaller scale.
   colLeftHH6 becomes display:contents so sbRow's ring/cat columns and the
   CTA wrapper lay out as one flex row inside sidebarBase - no markup moved,
   only unwrapped. ===== */
@media(min-width:641px) and (max-width:900px){
  .sidebarBase{display:flex;align-items:center;gap:22px;padding:16px 20px}
  .sidebarBase .sbRow{display:contents}
  /* SVG carries hardcoded width/height="88" for desktop - scale it to the
     wrapper or the ring overflows and the % label sits above it. */
  .sidebarBase .ringwrap{width:56px;height:56px}
  .sidebarBase .ringwrap svg{width:100%;height:100%;display:block}
  .sidebarBase .ringwrap .pct{font-size:13px}
  /* T1 preview puts the ready-count BESIDE the ring, not stacked under it. */
  .sidebarBase .ringcol{display:flex;align-items:center;gap:12px;text-align:left}
  .sidebarBase .lab{font-size:13.5px;font-weight:800;color:var(--navy);max-width:none;margin-top:0;text-align:left;white-space:nowrap}
  .sidebarBase .catcol{flex:1}
  #catsHH6{display:flex;gap:20px}
  #catsHH6 .catrow{flex:1;margin-bottom:0}
  #catsHH6 .catrow .nm{font-size:10.5px;font-weight:400}
  #catsHH6 .catrow .nm span{font-weight:400}
  .ctaWrapHH6{margin:0 !important;padding:0 !important;border:none !important;flex:none}
  /* Preview's CTA is solid, not the ghost style the real JS applies while
     the checklist is incomplete. */
  .ctaWrapHH6 #ctaHH6{width:auto;white-space:nowrap;padding:14px 26px;background:var(--cta) !important;color:#fff !important;border:none !important}
  .trackHH6 .cardFF1{width:118px}
  .viewportHH6{height:260px}
  /* The real desktop deck applies a fixed -68.87px recentering shift to the
     whole stack (viewport + nav + hint together) to compensate for the fan's
     asymmetric spread (4 cards right, 2 left). That's a constant computed
     from desktop's own card width, not viewport-aware — at this narrower
     width it pushed the nav row (prev/next/dots) off-screen to the left.
     Neutralised here; the deck sits a little off-centre within its own box
     instead, which is the safe tradeoff. */
  #stackWrapHH6{transform:none !important}
}

/* ===== Dedicated MOBILE Section 3 (<=640px): "M9 - literal fan deck (hero-sized)
   + sliding bottom-sheet summary". The deck renders first; the summary
   becomes a rounded "sheet" with a grabber handle directly underneath it.
   sidebarBase is physically MOVED in the DOM (see the matchMedia script
   near the end of the page) to sit after .sliderBase rather than reordered
   with CSS `order` inside a display:contents grid - that approach measured
   the grid row's height incorrectly and let the next section's background
   paint over the sheet's wrapped text. A real DOM move has no such
   ambiguity and is reverted automatically above 640px. ===== */
@media(max-width:640px){
  /* position:relative with top:0 deliberately overrides the base rule's
     position:sticky;top:84px (meant for desktop) - without the explicit
     top:0 reset, top:84px still applies under position:relative and
     visually shifts this whole box 84px down past its own grid row,
     bleeding into the next section. */
  /* Edge-to-edge like the M9 preview: break out of the page's 24px wrap
     gutter with negative side margins, white background (not the default
     #F4F6FA sidebar tone). */
  .sidebarBase{margin:4px -24px 0;padding:14px 20px 18px;border-radius:20px 20px 0 0;box-shadow:0 -10px 30px rgba(13,30,42,.12);position:relative;top:0;background:#fff}
  .sidebarBase::before{content:'';position:absolute;top:8px;left:50%;transform:translateX(-50%);width:36px;height:4px;border-radius:2px;background:var(--paper-edge)}
  /* Flatten into ONE row (ring | label+cats | CTA): sbRow's own flex wrapper
     is unwrapped so ringcol/catcol and the CTA wrapper become direct flex
     children of sidebarBase together, matching the M9 preview exactly
     instead of leaving the CTA on its own row underneath. */
  .sidebarBase{display:flex;align-items:center;gap:14px;padding-top:22px}
  .sidebarBase .sbRow{display:contents}
  /* The SVG carries hardcoded width/height="88" attributes for desktop - without
     scaling it to the wrapper the ring overflows and the % label sits above it
     instead of centred inside. */
  .sidebarBase .ringwrap{width:46px;height:46px}
  .sidebarBase .ringwrap svg{width:100%;height:100%;display:block}
  .sidebarBase .ringwrap .pct{font-size:11px}
  .sidebarBase .ringcol{flex:none}
  .sidebarBase .lab{display:none}
  .sidebarBase .catcol{flex:1;min-width:0}
  #labMirrorHH6{display:block;font-size:12.5px;font-weight:800;color:var(--navy);margin:0 0 3px}
  #catsHH6{display:block;white-space:normal}
  #catsHH6 .catrow{display:inline;margin-bottom:0}
  #catsHH6 .catrow:not(:last-child)::after{content:' · ';color:var(--muted);font-weight:400;font-size:10px}
  #catsHH6 .catrow .track{display:none}
  #catsHH6 .catrow .nm{display:inline;font-size:10px;font-weight:400;color:var(--muted);margin-bottom:0}
  #catsHH6 .catrow .nm span{margin-left:3px;font-weight:400}
  .ctaWrapHH6{margin:0 !important;padding:0 !important;border:none !important;flex:none}
  .ctaWrapHH6 #ctaHH6{width:auto;white-space:nowrap;padding:9px 14px;font-size:0;background:var(--cta) !important;color:#fff !important;border:none !important}
  .ctaWrapHH6 #ctaHH6::before{content:'Done →';font-size:11px}
  /* Section 4's own 52px top padding left a white band under the sheet,
     breaking the "sheet sits flush against what's next" read. Removed at
     this breakpoint only. */
  .sec4{padding-top:0}
  /* M9 preview deck used 112px "hero-sized" cards - smaller than desktop's
     132px, tuned for the narrower frame. Without this override the deck
     silently fell back to the unconditional 132px base rule. */
  .trackHH6 .cardFF1{width:112px}
  /* Same fixed -68.87px recentering shift as the tablet block above, same
     fix: it pushed the nav row (prev/next/dots) off the left edge of the
     390px frame entirely. Neutralised here. */
  #stackWrapHH6{transform:none !important}
}

/* ===== Section 4 (locked: X5 — processing time, hero wave recomposed) ===== */
.sec4{background:var(--white)}
.sec4 .wrap{max-width:1160px}

.waveWrapX1{position:relative;min-height:220px;overflow:hidden;background:var(--navy)}
.waveWrapX1 svg{position:absolute;top:0;right:0;height:100%;width:40%;transform:scaleX(-1)}
/* The mint takes a flat 40% of the band, but the content inside it (left
   column 300px + stats + 185px note) barely shrinks as the viewport narrows.
   Below ~1300 the mint therefore grows over the third stats column: measured
   101px of the 105px "Urgent" kicker sitting on mint at 901. Pulling the wave
   back to 28% across that range clears the stats from 1000 up and cuts the
   901 case to 11px, without dragging the mint out from under the note (which
   is what happens below about 26%). */
@media(min-width:901px) and (max-width:1300px){.waveWrapX1 svg{width:28%}}

.statsColsV1{display:flex}
.statsColsV1 .colV1{padding:0 13px;border-left:1px solid rgba(255,255,255,.14)}
.statsColsV1 .colV1:first-child{border-left:none;padding-left:0}
.statsColsV1 .colV1 .k{font:700 10.5px var(--mono);letter-spacing:.06em;text-transform:uppercase;color:var(--soft);display:block;margin-bottom:8px}
.statsColsV1 .colV1 .n{font:900 25px var(--mono);color:#fff;white-space:nowrap}
.statsColsV1 .colV1 .n span{font-size:11.5px;font-weight:700;color:rgba(255,255,255,.5)}
.statsColsV1 .colV1 .f{display:block;font-size:11px;color:rgba(255,255,255,.55);margin-top:6px}

.waveNoteV1{position:relative;z-index:2;flex:0 0 185px;color:var(--navy)}
.waveNoteV1 b{display:block;font-size:12.5px;margin-bottom:4px}
.waveNoteV1 small{font-size:10.5px;line-height:1.4;color:#2f5650;display:block}

.waveContentX5{position:relative;z-index:2;display:flex;align-items:center;min-height:220px;padding:0 36px;gap:30px;flex-wrap:nowrap;justify-content:space-between}
.waveContentX5 .leftX5{flex:0 0 300px;min-width:0}
.waveContentX5 .leftX5 .eb{display:block;font:700 11px var(--mono);text-transform:uppercase;letter-spacing:.06em;color:#79CFC2;margin-bottom:10px}
.waveContentX5 .leftX5 h3{font-size:clamp(17px,2vw,21px);font-weight:800;color:#fff;letter-spacing:-.02em;margin:0 0 8px;line-height:1.25;max-width:22ch}
.waveContentX5 .leftX5 p{font-size:12px;line-height:1.5;color:rgba(255,255,255,.72);max-width:36ch;margin:0}
.waveContentX5 .statsColsV1{flex:0 0 auto}
.waveContentX5 .waveNoteV1{flex:0 0 185px}
.procBarM3{display:none}

/* ===== Dedicated TABLET Section 4 (641-900px): "T4 - three tiles + mint note
   panel docked right". The wave curve is dropped for a hard colour split:
   navy left holds the intro plus three top-ruled figure tiles (the rule fades
   as likelihood drops), mint right becomes a full-height note panel. ===== */
@media(min-width:641px) and (max-width:900px){
  .waveWrapX1{min-height:0;overflow:hidden}
  .waveWrapX1 > svg{display:none}
  .waveContentX5{display:grid;grid-template-columns:minmax(0,1fr) 250px;
    grid-template-areas:"left note" "stats note";
    min-height:0;padding:0;gap:0;max-width:none;align-items:start}
  .waveContentX5 .leftX5{grid-area:left;flex:none;padding:26px 24px 0}
  .waveContentX5 .leftX5 h3{max-width:none}
  .waveContentX5 .leftX5 p{max-width:none}
  .waveContentX5 .statsColsV1{grid-area:stats;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;padding:18px 24px 26px}
  .statsColsV1 .colV1{padding:14px;border-left:none;border-top:2px solid var(--soft);background:rgba(255,255,255,.06);border-radius:0 0 12px 12px}
  /* The base sheet zeroes padding-left on the first column so the desktop row
     starts flush. That rule is .colV1:first-child, more specific than the
     .colV1 above, so it survives into this breakpoint and leaves card 1 with
     no left padding while cards 2 and 3 have 14px. Restore it here. */
  .statsColsV1 .colV1:first-child{padding-left:14px}
  .statsColsV1 .colV1:nth-child(2){border-top-color:rgba(121,207,194,.55)}
  .statsColsV1 .colV1:nth-child(3){border-top-color:rgba(121,207,194,.28)}
  .statsColsV1 .colV1 .k{font-size:9.5px;margin-bottom:9px}
  .statsColsV1 .colV1 .n{font-size:23px}
  .statsColsV1 .colV1 .n span{font-size:10.5px}
  .statsColsV1 .colV1 .f{font-size:10px}
  .waveContentX5 .waveNoteV1{grid-area:note;flex:none;background:#E2F1EE;padding:26px 22px;align-self:stretch;
    display:flex;flex-direction:column;justify-content:center}
  .waveContentX5 .waveNoteV1::before{content:'Art. 23';display:block;font:900 30px var(--mono);color:rgba(21,94,122,.25);margin-bottom:10px}
  .waveNoteV1 b{font-size:13px;margin-bottom:6px}
  .waveNoteV1 small{font-size:11px;line-height:1.5}
}

/* ===== Dedicated MOBILE Section 4 (<=640px): "M3 - proportional timeline bar
   + legend". One segmented bar shows how much of the range each window covers,
   with the three figures reading as a legend underneath; the note becomes a
   quiet left-ruled block rather than a mint card. ===== */
@media(max-width:640px){
  .waveWrapX1{min-height:0;overflow:hidden}
  .waveWrapX1 > svg{display:none}
  .waveContentX5{display:block;min-height:0;padding:26px 20px 22px;max-width:none}
  .waveContentX5 .leftX5{flex:none}
  .waveContentX5 .leftX5 h3{max-width:none;font-size:17px}
  .waveContentX5 .leftX5 p{max-width:none;font-size:11.5px}
  .procBarM3{display:flex;height:7px;border-radius:4px;background:rgba(255,255,255,.14);overflow:hidden;margin:20px 0 16px}
  .procBarM3 i{display:block;height:100%;font-style:normal}
  .procBarM3 i.a{background:var(--soft);flex:0 0 42%}
  .procBarM3 i.b{background:rgba(121,207,194,.55);flex:0 0 28%}
  .procBarM3 i.c{background:rgba(121,207,194,.25);flex:1}
  .waveContentX5 .statsColsV1{display:flex;gap:8px;flex:none}
  .statsColsV1 .colV1{flex:1;min-width:0;padding:0;border-left:none}
  .statsColsV1 .colV1 .k{font-size:9px;letter-spacing:.05em;margin-bottom:5px}
  .statsColsV1 .colV1 .k::before{content:'';display:inline-block;width:7px;height:7px;border-radius:50%;margin-right:5px;background:var(--soft);vertical-align:1px}
  .statsColsV1 .colV1:nth-child(2) .k::before{background:rgba(121,207,194,.55)}
  .statsColsV1 .colV1:nth-child(3) .k::before{background:rgba(121,207,194,.25)}
  .statsColsV1 .colV1 .n{font-size:16px}
  .statsColsV1 .colV1 .n span{font-size:9px}
  .statsColsV1 .colV1 .f{font-size:9px;margin-top:4px}
  .waveContentX5 .waveNoteV1{flex:none;background:rgba(226,241,238,.12);border-left:3px solid var(--soft);
    border-radius:0 10px 10px 0;padding:11px 13px;margin-top:18px;color:#fff}
  .waveNoteV1 b{color:#fff;font-size:11.5px;margin-bottom:3px}
  .waveNoteV1 small{color:rgba(255,255,255,.6);font-size:9.5px;line-height:1.45}
}

/* ===== Section 5 (locked: W4 — slot-release intelligence, calendar heatmap) ===== */
.sec5{background:var(--white);padding:52px 0}
.sec5 .eyebrow{color:var(--cta)}
.sec5 h2{font-size:clamp(23px,3vw,32px);font-weight:800;letter-spacing:-.03em;color:var(--navy);line-height:1.15;margin:10px 0 10px;max-width:28ch}
.sec5 .lede{font-size:14.5px;line-height:1.6;color:#46505a;max-width:62ch;margin:0}
.sec5 .wrap{max-width:1160px}
.headW4 .btn{margin-top:20px}

.pagegridW4{display:grid;grid-template-columns:380px 1fr;gap:44px;align-items:center;margin-bottom:28px}
@media(max-width:860px){.pagegridW4{grid-template-columns:1fr}}
.pagegridW4 .heatmapW4{display:grid;grid-template-columns:repeat(7,1fr);gap:9px}
.pagegridW4 .heatmapW4 .cellW4{border-radius:13px;padding:16px 8px 12px;text-align:center;min-height:118px;display:flex;flex-direction:column;justify-content:flex-end}
.pagegridW4 .heatmapW4 .cellW4 .dow{font:700 10px var(--mono);letter-spacing:.05em;text-transform:uppercase;margin-bottom:auto}
.pagegridW4 .heatmapW4 .cellW4 .pc{font:900 21px var(--mono);line-height:1}
.pagegridW4 .heatmapW4 .cellW4.lvl0{background:#F4F6FA;color:var(--muted)}
.pagegridW4 .heatmapW4 .cellW4.lvl1{background:#DDE9EE;color:var(--navy)}
.pagegridW4 .heatmapW4 .cellW4.lvl2{background:var(--soft);color:var(--navy)}
.pagegridW4 .heatmapW4 .cellW4.lvl4{background:var(--cta);color:#fff}

.hourstripV3{border-top:1px solid var(--paper-edge);padding-top:18px}
.hourstripV3 .labV3{font:700 10.5px var(--mono);letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin:0 0 12px}
.hourrowV3{display:grid;grid-template-columns:repeat(12,1fr);gap:4px}
.hourrowV3 .hcell{border-radius:5px;height:28px}
.hourrowV3 .hcell.lvl0{background:#F4F6FA}
.hourrowV3 .hcell.lvl1{background:#DDE9EE}
.hourrowV3 .hcell.lvl2{background:var(--soft)}
.hourrowV3 .hcell.lvl4{background:var(--cta)}
.hourlabelsV3{display:grid;grid-template-columns:repeat(12,1fr);gap:4px;margin-top:6px}
.hourlabelsV3 span{font:600 8.5px var(--mono);color:var(--muted);text-align:center}

.statstripW2{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;border-top:1px solid var(--paper-edge);padding-top:20px;margin-top:4px}
@media(max-width:900px){.statstripW2{grid-template-columns:repeat(2,1fr)}}
.statstripW2 .statcardLight{background:#F4F6FA;border-radius:13px;padding:15px 16px}
.statstripW2 .statcardLight .k{font:700 10.5px var(--mono);letter-spacing:.06em;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:6px}
.statstripW2 .statcardLight .v{font-size:12.5px;line-height:1.45;color:#46505a;margin:0}
.statstripW2 .statcardLight .v b{color:var(--navy)}
.answerBannerM2{display:none}

/* ===== Dedicated TABLET Section 5 (641-900px): "T1 - full-width week + 4-up
   tips". Intro text and the CTA share one row across the top so the 7-across
   heatmap keeps the full width beneath it; hour strip and the four tip cards
   both keep their desktop treatment rather than dropping to 2-up. ===== */
@media(min-width:641px) and (max-width:900px){
  .pagegridW4{grid-template-columns:1fr;gap:20px;margin-bottom:22px}
  .headW4{display:grid;grid-template-columns:minmax(0,1fr) auto;
    grid-template-areas:"eb cta" "h2 cta" "lede cta";column-gap:24px;align-items:center}
  .headW4 .eyebrow{grid-area:eb}
  .headW4 h2{grid-area:h2}
  .headW4 .lede{grid-area:lede}
  .headW4 .btn{grid-area:cta;margin-top:0;white-space:nowrap;align-self:center}
  .pagegridW4 .heatmapW4{gap:9px}
  .pagegridW4 .heatmapW4 .cellW4{min-height:96px;padding:14px 8px 11px}
  .pagegridW4 .heatmapW4 .cellW4 .pc{font-size:19px}
  .statstripW2{grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
  .statstripW2 .statcardLight{padding:13px 14px}
  .statstripW2 .statcardLight .k{font-size:9.5px}
  .statstripW2 .statcardLight .v{font-size:11px}
}

/* ===== Dedicated MOBILE Section 5 (<=640px): "M2 - answer-first banner +
   compact week grid + swipeable tips". The conclusion leads as a solid teal
   banner before the data; the 7-day grid stays intact but compact; the four
   tip cards scroll horizontally; the CTA is moved (see the matchMedia script
   near the end of the page) to sit last, after the tips. ===== */
@media(max-width:640px){
  .sec5{padding:40px 0}
  .pagegridW4{gap:16px;margin-bottom:16px}
  .answerBannerM2{display:block;background:var(--cta);border-radius:16px;padding:16px 18px;color:#fff;margin-bottom:14px}
  .answerBannerM2 .k{display:block;font:700 9.5px var(--mono);letter-spacing:.06em;text-transform:uppercase;color:rgba(255,255,255,.7);margin-bottom:6px}
  .answerBannerM2 .big{display:block;font:900 26px var(--mono);line-height:1;margin-bottom:6px}
  .answerBannerM2 .sub{font-size:11.5px;color:rgba(255,255,255,.85)}
  .pagegridW4 .heatmapW4{gap:4px}
  .pagegridW4 .heatmapW4 .cellW4{min-height:0;padding:9px 2px 7px;border-radius:9px;justify-content:flex-start}
  .pagegridW4 .heatmapW4 .cellW4 .dow{font-size:8px;letter-spacing:.03em;margin-bottom:5px}
  .pagegridW4 .heatmapW4 .cellW4 .pc{font-size:11px}
  .hourstripV3 .labV3{font-size:9.5px;margin-bottom:10px}
  .hourrowV3 .hcell{height:24px}
  .hourlabelsV3 span{font-size:7.5px}
  .statstripW2{display:flex;grid-template-columns:none;overflow-x:auto;gap:10px;margin:0 -24px;padding:16px 24px 4px;
    border-top:1px solid var(--paper-edge);scrollbar-width:none}
  .statstripW2::-webkit-scrollbar{display:none}
  .statstripW2 .statcardLight{flex:0 0 62%;padding:12px 14px}
  .statstripW2 .statcardLight .k{font-size:9px;margin-bottom:5px}
  .statstripW2 .statcardLight .v{font-size:11px}
  /* CTA relocated to the end of the section by the script below */
  .sec5 .wrap > .btn{display:block;text-align:center;margin-top:16px}
}

/* ===== Section 6 (locked: P3 — verified trust block, real logos + verified tick) ===== */
.sec6{background:var(--white);padding:52px 0}
.sec6 .eyebrow{color:var(--cta)}
.sec6 h2{font-size:clamp(23px,3vw,32px);font-weight:800;letter-spacing:-.03em;color:var(--navy);line-height:1.15;margin:10px 0 10px;max-width:28ch}
.sec6 .lede{font-size:14.5px;line-height:1.6;color:#46505a;max-width:62ch;margin:0}
.sec6 .wrap{max-width:1160px}

.pagegridM2{display:grid;grid-template-columns:300px 1fr;gap:36px;align-items:center}
@media(max-width:900px){.pagegridM2{grid-template-columns:1fr}}
.pagegridM2 .headM2 h2{margin-top:10px;font-size:clamp(19px,2.2vw,24px)}

.showcaseP3{display:flex;align-items:center;gap:22px}
.showcaseP3 .itemP3{flex:1;min-width:0;display:flex;flex-direction:column;align-items:center;gap:12px;text-align:center}
.showcaseP3 .itemP3 .logowrapP3{position:relative;height:36px;display:flex;align-items:center}
.showcaseP3 .itemP3 .logowrapP3 img{height:100%;width:auto}
.showcaseP3 .itemP3 .logowrapP3.chP3{font:900 15px var(--body);color:#0b0c0c;gap:8px;white-space:nowrap}
.showcaseP3 .itemP3 .logowrapP3.chP3 img{height:28px}
.showcaseP3 .itemP3 .tickP3{position:absolute;top:-8px;right:-14px;width:18px;height:18px;border-radius:50%;background:#1F6E63;color:#fff;font-size:10px;display:flex;align-items:center;justify-content:center;border:2px solid #fff}
.showcaseP3 .itemP3 .capP3{font-size:11px;color:var(--muted)}
.showcaseP3 .itemP3 .capP3 b{color:var(--navy);display:block}
.showcaseP3 .itemP3 .verlink{font-size:12.5px;font-weight:700;color:var(--cta);text-decoration:none}
.showcaseP3 .itemP3 .verlink:hover{text-decoration:underline}

/* ===== Dedicated TABLET Section 6 (641-900px): "T1 - heading column + 3-up
   showcase". Restores the desktop two-column split (the generic <=900px rule
   collapses it) at a tighter 260px heading column, with logo heights and gaps
   trimmed so the three marks never squeeze. ===== */
@media(min-width:641px) and (max-width:900px){
  .pagegridM2{grid-template-columns:260px minmax(0,1fr);gap:32px;align-items:center}
  .pagegridM2 .headM2 h2{font-size:22px}
  .sec6 .lede{font-size:13px}
  .showcaseP3{gap:20px}
  .showcaseP3 .itemP3{gap:11px}
  .showcaseP3 .itemP3 .logowrapP3{height:32px}
  .showcaseP3 .itemP3 .logowrapP3 img{max-width:100%}
  .showcaseP3 .itemP3 .logowrapP3.chP3{font-size:14px;gap:7px}
  .showcaseP3 .itemP3 .logowrapP3.chP3 img{height:25px}
  .showcaseP3 .itemP3 .capP3{font-size:11px;line-height:1.35}
  .showcaseP3 .itemP3 .capP3 b{font-size:13px}
}

/* ===== Dedicated MOBILE Section 6 (<=640px): "M2 - credential cards with
   full-width verify buttons". Each mark becomes a soft panel: ticked logo on
   the left, the figure right-aligned like a stat, and the verification link
   promoted to a full-width tappable button across the card. ===== */
@media(max-width:640px){
  .sec6{padding:40px 0}
  .pagegridM2{gap:18px}
  .pagegridM2 .headM2 h2{font-size:20px}
  .sec6 .lede{font-size:12.5px}
  .showcaseP3{display:flex;flex-direction:column;align-items:stretch;gap:10px}
  .showcaseP3 .itemP3{flex:none;display:grid;grid-template-columns:auto minmax(0,1fr);
    column-gap:16px;row-gap:10px;align-items:center;text-align:left;
    background:#F4F6FA;border-radius:14px;padding:14px 16px}
  .showcaseP3 .itemP3 .logowrapP3{height:28px;padding-right:6px}
  .showcaseP3 .itemP3 .logowrapP3 img{max-width:100%}
  .showcaseP3 .itemP3 .logowrapP3.chP3{font-size:14px;gap:7px}
  .showcaseP3 .itemP3 .logowrapP3.chP3 img{height:24px}
  .showcaseP3 .itemP3 .tickP3{top:-8px;right:-8px;width:17px;height:17px;font-size:9.5px;border-color:#F4F6FA}
  .showcaseP3 .itemP3 .capP3{text-align:right;font-size:10.5px}
  .showcaseP3 .itemP3 .capP3 b{font-size:15px;font-weight:900;letter-spacing:-.02em;line-height:1.1}
  .showcaseP3 .itemP3 .verlink{grid-column:1/-1;display:block;text-align:center;
    background:#fff;border:1px solid var(--paper-edge);border-radius:10px;padding:9px 0;font-size:12px}
}

/* ===== Section 7 (locked: the REAL standard site FAQ accordion, .tr-faqpanel / .tr-faqd — verified against the live /tour-packages page) ===== */
.tr-sec{padding:64px 0}
.tr-sec .sec-head{max-width:60ch;margin:0 auto 36px;text-align:center}
.tr-sec .sec-head .eyebrow{color:var(--cta)}
.tr-sec .sec-head h2{font-size:clamp(23px,3vw,32px);font-weight:800;letter-spacing:-.03em;color:var(--navy);line-height:1.15;margin:10px 0 0}
.tr-faqpanel{background:#fff;border:1px solid var(--paper-edge);border-radius:18px;padding:6px 30px;max-width:80ch;margin:0 auto;box-shadow:0 16px 40px -30px rgba(40,50,70,.5)}
.tr-faqd details{border-bottom:1px solid var(--paper-edge);padding:18px 0}
.tr-faqd details:last-child{border-bottom:0}
.tr-faqd summary{font-family:var(--display);font-size:19px;color:var(--navy);font-weight:600;cursor:pointer;list-style:none;display:flex;justify-content:space-between;align-items:center;gap:16px}
.tr-faqd summary::-webkit-details-marker{display:none}
.tr-faqd summary::after{content:"+";font-size:22px;color:var(--cta);flex:0 0 auto;font-weight:700}
.tr-faqd details[open] summary::after{content:"\2013"}
.tr-faqd p{margin:12px 0 0;color:#3a4b55;font-size:16px;line-height:1.65}

/* ---- SECTION 8: real .tier/.tiers component, verbatim from destinations/show.blade.php ---- */
.pricesec{padding:64px 0;background:var(--white)}
.pricesec .sec-head{max-width:60ch;margin:0 auto 36px;text-align:center}
.pricesec .sec-head h2{font-size:clamp(23px,3vw,32px);font-weight:800;letter-spacing:-.03em;color:var(--navy);line-height:1.15;margin:10px 0 0}
.tiers{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;align-items:stretch}
.tier{display:flex;flex-direction:column;background:var(--white);border:1px solid var(--paper-edge);border-radius:12px;padding:26px 24px;position:relative}
.tier.feat{background:var(--navy);border-color:var(--navy);box-shadow:var(--shadow);transform:scale(1.04)}
.tier.feat .name{color:var(--soft)}
.tier.feat .price{color:#fff}
.tier.feat .price small{color:#aab0b5}
.tier.feat .sub{color:#cfd4d8}
.tier.feat li{color:#e4e7ea}
.tier.feat li .chk{color:var(--soft)}
.tier .badge{position:absolute;top:-12px;left:24px;background:var(--soft);color:var(--navy);font-family:var(--mono);font-size:11px;letter-spacing:.08em;text-transform:uppercase;font-weight:700;padding:4px 10px;border-radius:20px}
.tier .name{font-family:var(--display);font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--stamp-text);margin:0 0 8px}
.tier .price{font-family:var(--display);font-size:42px;font-weight:800;letter-spacing:-.02em;color:var(--navy);line-height:1}
.tier .price small{font-family:var(--mono);font-size:13px;color:var(--muted);font-weight:400;letter-spacing:.04em}
.tier .qline{font-family:var(--display);font-size:16px;font-weight:700;color:var(--cta);margin:6px 0 16px}
.tier.feat .qline{color:var(--soft)}
.tier .sub{font-size:14px;color:var(--muted);margin:6px 0 18px}
.tier ul{list-style:none;padding:0;margin:0 0 22px;flex:1}
.tier li{position:relative;padding-left:26px;margin-bottom:10px;font-size:14.5px;color:var(--ink)}
.tier li .chk{position:absolute;left:3px;top:1px;color:var(--stamp);font-weight:700;font-size:13px}
.tier .btn{width:100%;text-align:center}
.tier .fine{font-size:11.5px;color:var(--muted);text-align:center;margin-top:10px}
@media(max-width:760px){.tiers{grid-template-columns:1fr}.tier.feat{transform:none}}

/* ===== Dedicated TABLET Section 8 (641-900px): "T1 - 3-up compact". Holds the
   desktop three-across comparison at tablet width by trimming padding, price
   size and list type; the featured card swaps its scale(1.04) for a shadow so
   it still reads as recommended without overlapping its neighbours. ===== */
@media(min-width:641px) and (max-width:900px){
  .pricesec{padding:48px 0}
  .pricesec .sec-head{margin-bottom:26px}
  .tiers{grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
  .tier{padding:20px 16px;border-radius:14px}
  .tier.feat{transform:none;box-shadow:0 14px 34px rgba(13,30,42,.18)}
  .tier .badge{top:-10px;left:16px;font-size:9.5px;padding:4px 9px}
  .tier .name{font-size:10px;margin-bottom:6px}
  .tier .price{font-size:30px}
  .tier .price small{font-size:11px}
  .tier .qline{font-size:12px;margin:6px 0 13px;line-height:1.35}
  .tier ul{margin-bottom:15px}
  .tier li{font-size:11.5px;line-height:1.4;padding-left:19px;margin-bottom:7px}
  .tier li .chk{left:0;font-size:11px}
  .tier .btn{padding-left:8px;padding-right:8px}
  .tier .fine{font-size:10.5px}
}

/* ===== Dedicated MOBILE Section 8 (<=640px): "M4 - price-first accordion".
   The three tiers collapse into one bordered list showing name, qualifying
   line and price only; tapping a row reveals its features, CTA and fine print
   (see the .m4open script near the end of the page). "Most chosen" opens by
   default and keeps the navy treatment. ===== */
@media(max-width:640px){
  .pricesec{padding:40px 0}
  .pricesec .sec-head{margin-bottom:18px;text-align:left}
  .pricesec .sec-head h2{font-size:20px}
  .tiers{grid-template-columns:1fr;gap:0;border:1px solid var(--paper-edge);border-radius:16px;overflow:hidden}
  .tier{display:grid;grid-template-columns:minmax(0,1fr) auto 16px;
    grid-template-areas:"badge badge badge" "name price caret" "qline price caret" "list list list" "cta cta cta" "fine fine fine";
    column-gap:10px;row-gap:0;padding:15px 16px;border:0;border-bottom:1px solid var(--paper-edge);
    border-radius:0;cursor:pointer;-webkit-tap-highlight-color:transparent}
  .tiers .tier:last-child{border-bottom:0}
  .tier::after{content:'›';grid-area:caret;align-self:center;justify-self:end;
    font:700 16px var(--body);color:var(--muted);line-height:1;transform:rotate(90deg);transition:transform .15s}
  .tier.m4open::after{transform:rotate(-90deg)}
  .tier.feat::after{color:#aab0b5}
  .tier .badge{grid-area:badge;position:static;justify-self:start;font-size:8.5px;padding:2px 7px;margin-bottom:6px}
  .tier .name{grid-area:name;font-size:10.5px;margin:0 0 4px}
  .tier .qline{grid-area:qline;font-size:12px;margin:0}
  .tier .price{grid-area:price;align-self:center;text-align:right;font-size:26px;white-space:nowrap}
  .tier .price small{display:block;font-size:10px;margin-top:3px}
  .tier ul{grid-area:list;display:none;margin:14px 0 13px}
  .tier li{font-size:12px;line-height:1.4;padding-left:21px;margin-bottom:7px}
  .tier li .chk{left:0;font-size:11.5px}
  .tier .btn{grid-area:cta;display:none}
  .tier .fine{grid-area:fine;display:none;font-size:10.5px;margin-top:8px}
  .tier.m4open ul,.tier.m4open .fine{display:block}
  .tier.m4open .btn{display:inline-block}
  .tier.feat .fine{color:#aab0b5}
  .pricenote{margin-top:16px !important;padding:12px 14px !important;font-size:11.5px !important}
}

/* ---- SECTION 9: reuses the existing .barwrap/.bar-e2/.barcontent/.side classes (defined above for Section 1), only .v4a-scoped additions here ---- */
.barwrap.v4a{min-height:150px;margin-top:0}
.v4a .barcontent{min-height:150px;gap:18px;flex-wrap:wrap}
.v4a .photo{width:54px;height:54px;border-radius:50%;overflow:hidden;border:2px solid var(--cta);flex:none}
.v4a .photo img{width:100%;height:100%;object-fit:cover;display:block}
.v4a .who b{display:block;font-size:15px}
.v4a .who span{display:block;font-size:12px;font-weight:700;color:var(--cta);margin-top:2px}
.v4a .side.right .acts{display:flex;gap:10px;flex-wrap:wrap}
.v4a .side.right .acts a{display:inline-flex;align-items:center;gap:7px;height:44px;padding:0 18px;border-radius:11px;font:800 13px var(--body);text-decoration:none;white-space:nowrap}
.v4a .side.right .acts a svg{position:static;width:16px;height:16px;flex:none}
.v4a .wa{background:#1FA855;color:#fff}
.v4a .cal{background:rgba(255,255,255,.1);color:#fff;border:1.5px solid rgba(255,255,255,.28)}
@media(max-width:820px){.v4a .barcontent{min-height:auto;padding:28px 0}.v4a.bar-e2 > svg{width:70%;opacity:.5}}

/* ===== Dedicated TABLET Section 9 (641-900px): "T1 - single navy row".
   This bar carries .bar-e2, so the Section 1 tablet lock above would strip its
   blob and move the navy onto .barcontent; these .v4a-scoped rules put the
   desktop shape back at tablet size - blob behind the left half, photo and
   both lines on it, both actions right - with the blob widened and the text
   column capped so the headline can never run off the mint onto the navy. ===== */
@media(min-width:641px) and (max-width:900px){
  .barwrap.bar-e2.v4a{background:var(--navy);overflow:hidden;min-height:118px;margin-top:0}
  .bar-e2.v4a > svg{display:block;width:68%;opacity:1}
  .bar-e2.v4a .wrap.barcontent{background:none;border-radius:0;min-height:118px;padding:0 24px;gap:18px;align-items:center;flex-wrap:nowrap}
  .bar-e2.v4a .side.left{flex:none;display:flex;align-items:center;gap:18px;color:var(--navy)}
  .bar-e2.v4a .photo{width:54px;height:54px}
  .bar-e2.v4a .who{max-width:280px;min-width:0}
  .bar-e2.v4a .who b{font-size:14.5px;line-height:1.25}
  .bar-e2.v4a .who span{font-size:12px}
  .bar-e2.v4a .side.right{margin-left:auto;flex:none;padding:0;gap:0}
  .bar-e2.v4a .side.right .acts{gap:10px;flex-wrap:nowrap}
}

/* ===== Dedicated MOBILE Section 9 (<=640px): "M1 - full-bleed navy card with
   stacked actions". The desktop strip at phone width: the blob is dropped, the
   navy stays on the wrapper, photo and both lines share one row, and the two
   actions become full-width stacked buttons so each is an easy thumb target.
   Nothing added, nothing dropped, both labels shown in full. ===== */
@media(max-width:640px){
  .barwrap.bar-e2.v4a{background:var(--navy);overflow:hidden;min-height:auto;margin-top:0;box-shadow:none;border-radius:0}
  .bar-e2.v4a > svg{display:none}
  .bar-e2.v4a .wrap.barcontent{display:grid;grid-template-columns:1fr;background:var(--navy);
    border-radius:0;min-height:auto;padding:20px;gap:16px}
  .bar-e2.v4a .side.left{display:flex;align-items:center;gap:14px;padding:0;color:#fff}
  .bar-e2.v4a .photo{width:54px;height:54px}
  .bar-e2.v4a .who{min-width:0}
  .bar-e2.v4a .who b{font-size:15px;font-weight:800;line-height:1.25;color:#fff}
  .bar-e2.v4a .who span{font-size:12px;font-weight:700;color:#79CFC2;margin-top:3px}
  .bar-e2.v4a .side.right{margin-left:0;padding:0;gap:0}
  .bar-e2.v4a .side.right .acts{display:flex;flex-direction:column;gap:9px;width:100%;flex-wrap:nowrap}
  .bar-e2.v4a .side.right .acts a{width:100%;justify-content:center}
}

/* ---- SECTION 10: real .tm-tiles star rating + V3-G layered-card carousel, heading left of it, real Trustpilot "Review us" TrustBox embed ---- */
.tmsec{background:#F4F6FA;padding:60px 0}
.tmSplit{display:grid;grid-template-columns:400px 1fr;gap:40px;align-items:center;max-width:1180px;margin:0 auto}
@media(max-width:860px){.tmSplit{grid-template-columns:1fr;gap:24px}}
.tmsec .sec-head{max-width:60ch;margin:0 auto 32px;text-align:center}
.tmsec .sec-head h2{font-size:clamp(23px,3vw,32px);font-weight:800;letter-spacing:-.03em;color:var(--navy);line-height:1.15;margin:10px 0 0}
.sec-head.tmSplit-head{text-align:left;max-width:none;margin:0}
.tmSplit-head .eyebrow{color:var(--cta)}
.tmSplit-desc{margin:14px 0 0;font-size:13.5px;line-height:1.6;color:var(--muted);max-width:38ch}
.tprp-write-wrap{margin-top:16px}
.tm-tiles{display:flex;gap:3px}
.tm-tiles i{width:22px;height:22px;background:var(--stamp);display:flex;align-items:center;justify-content:center;border-radius:3px}
.tm-tiles i svg{width:13px;height:13px;fill:#fff;stroke:none}
.carWrap{max-width:760px;margin:0 auto}
.carStack{position:relative;min-height:300px}
.carCard{position:absolute;background:#fff;border:1px solid var(--paper-edge);border-radius:18px;will-change:transform,opacity}
.carCard{transition:transform .55s cubic-bezier(.22,.9,.3,1),opacity .4s ease,box-shadow .4s ease !important}
.carCard blockquote{margin:0 0 8px;font-size:13px;line-height:1.5;color:var(--navy)}
.carCard .meta{font-size:10.5px;color:var(--muted);font-weight:700}
.carCard[data-slot="left"]{top:44px;left:0;width:64%;padding:20px 24px;transform:rotate(-6deg);z-index:1;box-shadow:0 20px 40px -30px rgba(0,0,0,.25);opacity:1}
.carCard[data-slot="right"]{top:44px;left:auto;right:0;width:64%;padding:20px 24px;transform:rotate(6deg);z-index:1;box-shadow:0 20px 40px -30px rgba(0,0,0,.25);opacity:1}
.carCard[data-slot="left"] blockquote,.carCard[data-slot="right"] blockquote{min-height:60px}
.carCard[data-slot="front"]{top:0;left:50%;width:62%;padding:34px 36px;transform:translateX(-50%) rotate(0deg);z-index:2;box-shadow:0 30px 60px -30px rgba(20,34,46,.35)}
.carCard[data-slot="front"] blockquote{font-family:var(--display);font-weight:700;font-size:clamp(19px,2.4vw,24px);line-height:1.4;min-height:135px}
.carCard[data-slot="front"] .meta.frontMeta{display:flex;align-items:center;gap:12px;margin-top:18px;font-size:12px}
.carCard[data-slot="front"] .meta.frontMeta img{width:34px;height:34px;border-radius:50%;object-fit:cover}
.carCard[data-slot="front"] .tm-tiles{margin-bottom:14px}
.carCard .frontMeta,.carCard .tm-tiles{display:none}
.carCard .backMeta{display:block}
.carCard[data-slot="front"] .backMeta{display:none}
.carDots{display:flex;gap:8px;justify-content:center;margin-top:28px}
.carDots button{width:9px;height:9px;border-radius:50%;background:var(--paper-edge);border:0;padding:0;cursor:pointer;transition:background .2s,transform .2s}
.carDots button.on{background:var(--stamp);transform:scale(1.25)}
.carDots button:focus-visible{outline:2px solid var(--cta);outline-offset:3px}
.carPause{display:flex;align-items:center;justify-content:center;gap:7px;margin-top:14px;font-size:11.5px;color:var(--muted);font-weight:600}
.carPause svg{width:13px;height:13px}

/* ===== Dedicated TABLET Section 10 (641-900px): "T1 - heading left + layered
   deck". Restores the desktop two-column split (the generic <=860px rule
   collapses it) at a narrower 286px heading column, and rescales the deck so
   the front card and the two rotated cards behind it all still read. The
   Trustpilot TrustBox block is deliberately left alone. ===== */
@media(min-width:641px) and (max-width:900px){
  .tmsec{padding:48px 0}
  .tmSplit{grid-template-columns:286px minmax(0,1fr);gap:28px;align-items:center}
  .tmSplit-head h2{font-size:23px}
  .tmSplit-desc{font-size:13px}
  .carStack{min-height:280px}
  .carCard blockquote{font-size:13px;line-height:1.45}
  .carCard .meta{font-size:10.5px}
  .carCard[data-slot="left"]{top:40px;width:62%;padding:18px 20px}
  .carCard[data-slot="right"]{top:40px;width:62%;padding:18px 20px}
  .carCard[data-slot="left"] blockquote,.carCard[data-slot="right"] blockquote{min-height:56px}
  .carCard[data-slot="front"]{width:76%;padding:26px 28px}
  .carCard[data-slot="front"] blockquote{font-size:19px;line-height:1.4;min-height:106px}
  .carCard[data-slot="front"] .meta.frontMeta{gap:11px;margin-top:16px;font-size:12px}
  .carCard[data-slot="front"] .meta.frontMeta img{width:30px;height:30px}
  .carDots{margin-top:20px}
}

/* ===== Dedicated MOBILE Section 10 (<=640px): "M6 - card pile seen from
   above". Instead of fanning sideways (which leaves the back cards half-read
   at phone width), the three reviews stack like a pile: the front card takes
   the full width and the two behind it show only their edges below it. Same
   JS, same slots - only the slot geometry changes. ===== */
@media(max-width:640px){
  .tmsec{padding:44px 0}
  .tmSplit{grid-template-columns:1fr;gap:18px}
  .tmSplit-head h2{font-size:21px}
  .tmSplit-desc{font-size:13px}
  .carStack{min-height:0;height:230px}
  /* All three share one box and one height; the pile offset is done purely
     with transform so the base .carCard transform transition animates the
     shuffle. (Offsetting with top/left/right instead would snap instantly -
     those properties aren't in the transition list.) */
  .carStack .carCard{height:196px;overflow:hidden;top:0;left:0;right:0;width:auto;
    transform-origin:50% 0}
  .carCard .tm-tiles i{width:18px;height:18px}
  .carCard .tm-tiles i svg{width:11px;height:11px}
  .carCard[data-slot="front"]{padding:20px;transform:translateY(0) scaleX(1);
    z-index:3;box-shadow:0 24px 48px -30px rgba(20,34,46,.45)}
  .carCard[data-slot="right"]{padding:20px;transform:translateY(16px) scaleX(.95);
    z-index:2;box-shadow:0 14px 30px -28px rgba(20,34,46,.4)}
  .carCard[data-slot="left"]{padding:20px;transform:translateY(32px) scaleX(.90);
    z-index:1;box-shadow:0 10px 24px -26px rgba(20,34,46,.35)}
  /* the two behind the front card read as depth, not as half-cut text */
  .carCard[data-slot="right"] > *,.carCard[data-slot="left"] > *{visibility:hidden}
  .carCard[data-slot="front"] blockquote{font-size:16.5px;line-height:1.4;min-height:92px}
  .carCard[data-slot="front"] .meta.frontMeta{gap:10px;margin-top:14px;font-size:11.5px}
  .carCard[data-slot="front"] .meta.frontMeta img{width:28px;height:28px}
  .carDots{margin-top:20px}
  .carPause{font-size:11px;margin-top:12px}
  /* TrustBox is moved to the end of the section by the script below */
  .carWrap > .tprp-write-wrap{margin-top:20px}
}

/* Real phone-country combo (partials.phone-country), reused verbatim */
.pc-combo{position:relative;display:flex;border:1.5px solid var(--paper-edge);border-radius:10px;background:#fff;transition:border-color .15s,box-shadow .15s}
.pc-combo:focus-within{border-color:var(--cta);box-shadow:0 0 0 3px rgba(21,94,122,.14)}
.pc-btn{display:flex;align-items:center;gap:6px;padding:0 10px;background:#f4f7f9;border:0;border-right:1.5px solid var(--paper-edge);border-radius:10px 0 0 10px;cursor:pointer;font:700 13px var(--body);color:var(--ink);white-space:nowrap}
.pc-btn .pc-fl{display:flex;line-height:0}
.pc-fl-img{width:18px;height:13px;border-radius:2px;display:block;object-fit:cover;box-shadow:0 0 0 1px rgba(0,0,0,.09)}
.pc-btn .pc-car{color:var(--muted);font-size:9px}
.pc-input{flex:1;min-width:0;border:0!important;padding:10px 11px;font:600 13.5px var(--body);border-radius:0 10px 10px 0;background:transparent;color:var(--ink);box-shadow:none!important}
.pc-input:focus{outline:none}
.pc-err{position:absolute;top:100%;left:2px;color:#c0492f;font:600 11px var(--body);margin:5px 0 0;white-space:nowrap}
.pc-combo.pc-invalid{border-color:#c0492f}
.pc-pop{position:absolute;z-index:60;top:calc(100% + 6px);left:0;width:270px;max-width:90vw;background:#fff;border:1px solid var(--paper-edge);border-radius:12px;box-shadow:var(--lift-2);padding:8px}
.pc-pop[hidden]{display:none}
.pc-search{width:100%;padding:8px 10px;border:1.5px solid var(--paper-edge);border-radius:8px;font:600 12.5px var(--body);margin:0 0 6px}
.pc-search:focus{outline:none;border-color:var(--cta)}
.pc-list{max-height:200px;overflow:auto;margin:0;padding:0;list-style:none}
.pc-opt{display:flex;align-items:center;gap:9px;padding:8px 9px;border-radius:8px;cursor:pointer;font:600 13px var(--body)}
.pc-opt:hover,.pc-opt.pc-hl{background:#eef4f6}
.pc-opt .pc-nm{flex:1;color:var(--ink)}
.pc-opt .pc-dc{color:var(--muted);font-weight:700;font-size:12px}

/* ===== Family/group/student discount strip (locked: "G4 - bordered strip
   below the cards"). Deliberately sits AFTER .tiers, not between the heading
   and the cards: the "Most chosen" badge is absolutely positioned on a card
   scaled 1.04, so it overhangs the grid by 20px on desktop and 9px on tablet
   and lands on top of anything placed in that gap. ===== */
.discG4{display:flex;align-items:center;justify-content:space-between;gap:18px;
  margin-top:22px;padding:16px 20px;background:var(--white);
  border:1px solid var(--paper-edge);border-radius:12px}
.discG4 .tx{font:600 12.5px/1.5 var(--body);color:var(--muted)}
.discG4 .tx b{display:block;font-weight:800;color:var(--navy);font-size:13.5px;margin-bottom:2px}
.discG4 .btn{flex:none;margin:0;padding:10px 18px;font-size:13px;white-space:nowrap}
@media(max-width:760px){
  .discG4{flex-direction:column;align-items:stretch;gap:12px;margin-top:18px}
  .discG4 .btn{width:100%;text-align:center}
}
@media(max-width:640px){.discG4{padding:14px 16px}.discG4 .tx{font-size:11.5px}}

/* ===== MOBILE SEAM TIGHTENING (<=640px) =================================
   Every section carries its own top AND bottom padding, so on mobile each
   seam stacked both: 104px above .sec3, 92px above .sec5, 80px above .sec6.
   The previous section's bottom padding is already enough on its own, so the
   arriving section's TOP padding is cut to land each seam at ~56px ink to
   ink. Bottom padding is left alone - it feeds the NEXT seam.
   THIS BLOCK MUST STAY LAST IN THE SHEET. .sec5 (~line 806) and .sec6
   (~line 875) each have their own earlier <=640px block setting
   "padding:40px 0" as a shorthand; an equally specific rule only wins the
   top half of that if it comes later in source order. ===== */
@media(max-width:640px){
  .sec3{padding-top:4px}   /* 52 (sec2 pb) +  4 = 56 */
  .sec5{padding-top:4px}   /* 52 (sec4 pb) +  4 = 56 */
  .sec6{padding-top:16px}  /* 40 (sec5 pb) + 16 = 56 */
}
/* Same treatment for TABLET (641-900px), where all three seams were 104.
   Every contributing bottom padding is 52 here, so one value does all three. */
@media(min-width:641px) and (max-width:900px){
  .sec3{padding-top:8px}   /* 52 (sec2 pb) + 8 = 60 */
  .sec5{padding-top:8px}   /* 52 (sec4 pb) + 8 = 60 */
  .sec6{padding-top:8px}   /* 52 (sec5 pb) + 8 = 60 */
}
/* Same treatment for DESKTOP (>900px), where the seams were 104/124/104.
   .sec4 is the one section whose own bottom padding (72, from the sitewide
   section rhythm) already overshoots the 64 target on its own, so it is
   trimmed as well rather than zeroing .sec5's top padding entirely. */
@media(min-width:901px){
  .sec3{padding-top:12px}    /* 52 (sec2 pb) + 12 = 64 */
  .sec4{padding-bottom:40px} /* was 72 */
  .sec5{padding-top:24px}    /* 40 (sec4 pb) + 24 = 64 */
  .sec6{padding-top:12px}    /* 52 (sec5 pb) + 12 = 64 */
}

/* ===== Slot-bar strapline, one wording per breakpoint ====================
   The bar gives this line very different room at each width (a 230px column
   on desktop, a flex cell between the counters on tablet, a full-width band
   on mobile), so rather than one sentence that reflows badly, each size gets
   its own. Exactly one span is ever displayed, which also keeps .miniDisc to
   a single flex child when the tablet rule turns it into a flex container.
   Kept last in the sheet for the same source-order reason as above. ===== */
.miniDisc .tOnly,.miniDisc .mOnly{display:none}
@media(min-width:641px) and (max-width:900px){
  .miniDisc .dOnly,.miniDisc .mOnly{display:none}
  .miniDisc .tOnly{display:inline}
}
@media(max-width:640px){
  .miniDisc .dOnly,.miniDisc .tOnly{display:none}
  .miniDisc .mOnly{display:inline}
}
</style>
@endverbatim
@endpush

@section('content')
{{-- Shared across every country hub: the document photos and trust logos are
     the same Schengen set regardless of destination. --}}
@php($__a = asset('assets/appointments/shared') . '/')
@include('partials.breadcrumbs', ['crumbs' => [['name' => 'Home', 'url' => '/'], ['name' => 'Schengen visa', 'url' => '/schengen-visa'], ['name' => 'Czechia', 'url' => null], ['name' => 'Appointments', 'url' => null]]])

{{-- No <main> here: layouts.public already wraps @yield('content') in one, and a
     second nested main with the same id is invalid HTML and a duplicate landmark. --}}

<!-- ===================== SECTION 1: HERO (E2, locked) ===================== -->
<section class="apt-hero-c" id="appt-hero">
  <div class="ribbon"><span class="rbtxt">Czechia has <b>one</b> UK visa centre, in London. The Czech consulate in Manchester takes no visa applications, so do not travel there</span></div>
  <div class="body"><div class="wrap">
    <div class="heroTopGrid">
      <div>
        <p class="eyebrow">Czechia appointments for United Kingdom residents</p>
        <h1>Book your appointment for <em>Czechia</em> from UK</h1>
        <p class="lede">Tell us your dates and we'll hunt for the earliest real slot across every centre, so you get an appointment booked in time for your trip.</p>
        <div class="heroCtas">
          <a class="btn" href="#hubFormCta" onclick="document.getElementById('hubPhone').focus();return true;">Book Czechia slots →</a>
          <a class="heroCtaSecondary" href="https://wa.me/447882747584" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="#25D366"><path d="M.057 24l1.687-6.163a11.867 11.867 0 0 1-1.587-5.946C.16 5.335 5.495 0 12.05 0a11.817 11.817 0 0 1 8.413 3.488 11.824 11.824 0 0 1 3.48 8.414c-.003 6.557-5.338 11.892-11.893 11.892a11.9 11.9 0 0 1-5.688-1.448L.057 24zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884a9.86 9.86 0 0 0 1.51 5.26l-.999 3.648 3.978-1.607zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
            Talk to our team
          </a>
        </div>
        <a class="xhero" href="/schengen-visa-application-uk/czechia/">
          <span class="ic" aria-hidden="true">?</span>
          <span class="tx"><span class="q">Not sure you actually need a Czechia visa at all?</span><span class="a">Check eligibility first →</span></span>
        </a>
      </div>
      <div class="hero-graphic">
        <svg class="hero-svg" viewBox="0 0 640 510" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Czechia destination photo">
          <defs>
            <clipPath id="hero-lobe-clip">
              <path d="M 286 146 C 292 68, 355 38, 422 42 C 518 48, 594 128, 594 238 C 594 368, 494 470, 336 472 C 194 474, 102 392, 102 288 C 102 198, 174 140, 286 146 Z"></path>
            </clipPath>
            <linearGradient id="lobe-border-grad" x1="110" y1="340" x2="585" y2="170" gradientUnits="userSpaceOnUse">
              <stop offset="0%" stop-color="var(--soft)" stop-opacity=".4"></stop>
              <stop offset="38%" stop-color="var(--soft)"></stop>
              <stop offset="75%" stop-color="var(--cta)"></stop>
              <stop offset="100%" stop-color="#0c4a5f"></stop>
            </linearGradient>
          </defs>
          <g clip-path="url(#hero-lobe-clip)">
            <image href="https://beyondpassports.co.uk/assets/img/destinations/czechia.jpg" x="96" y="36" width="506" height="442" preserveAspectRatio="xMidYMid slice"></image>
          </g>
          <path d="M 286 146 C 292 68, 355 38, 422 42 C 518 48, 594 128, 594 238 C 594 368, 494 470, 336 472 C 194 474, 102 392, 102 288 C 102 198, 174 140, 286 146 Z" stroke="url(#lobe-border-grad)" stroke-width="11" stroke-linejoin="round" fill="none"></path>
        </svg>
        <img class="hero-rect-img" src="https://beyondpassports.co.uk/assets/img/destinations/czechia.jpg" alt="Czechia destination photo">
        <div class="heroPillFF2">
          <span class="ringwrap"><img src="https://flagcdn.com/w80/cz.png" alt="Czechia flag"></span>
          <div class="txt"><b>Czechia</b><span>Schengen Visa Appointment</span></div>
        </div>
      </div>
    </div>
    <div class="formrow">
      <div class="fieldc"><label>Nationality</label><select id="natSelect" data-native></select></div>
      <div class="fieldc"><label>UK status</label><select id="statusSelect" data-native></select></div>
      <div class="fieldc"><label>Phone</label>
        <div class="pc-combo" data-pc data-pc-default="GB">
          <button type="button" class="pc-btn" data-pc-toggle aria-haspopup="listbox" aria-expanded="false" aria-label="Select country dialling code">
            <span class="pc-fl" data-pc-fl><img class="pc-fl-img" src="https://beyondpassports.co.uk/assets/flags/gb.svg" alt="" width="20" height="15"></span><span class="pc-dc" data-pc-dc>+44</span><span class="pc-car" aria-hidden="true">▾</span>
          </button>
          <input type="tel" id="hubPhone" name="hubPhone" class="pc-input" placeholder="7911 123456" inputmode="tel" autocomplete="tel">
          <input type="hidden" name="hubPhone_dialcode" value="+44" data-pc-dial>
          <div class="pc-pop" data-pc-pop role="listbox" aria-label="Country" hidden></div>
        </div>
      </div>
      <a class="btn" id="hubFormCta" href="#hubFormCta" onclick="document.getElementById('hubPhone').focus();return true;">Book Czechia slots →</a>
    </div>
    <div class="hubRedirectStrip" id="hubRedirectStrip" hidden>
      <span class="hrs-ring"><svg width="40" height="40" viewBox="0 0 40 40"><circle class="bg" cx="20" cy="20" r="15"></circle><circle class="fg" id="hrsFg" cx="20" cy="20" r="15"></circle></svg><span class="hrs-wac"><span class="hrs-disc"><svg width="13" height="13" viewBox="0 0 24 24" fill="#fff"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.7 4.8-1.3A10 10 0 1 0 12 2zm5.5 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .1-1.7-.1-.4-.1-.9-.3-1.6-.6-2.8-1.2-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8s.7-2 .9-2.2c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.1.1.3 0 .5l-.4.5-.3.3c-.2.2-.3.4-.1.7.2.3.9 1.4 1.9 2.3 1.3 1.1 2.3 1.5 2.6 1.6.3.1.5.1.7-.1l.9-1c.2-.2.4-.2.6-.1l1.9.9c.3.2.5.2.5.4.1.1.1.8-.2 1.4z"/></svg></span></span></span>
      <span class="hrs-txt"><b>You're all set.</b><span id="hrsText">Opening WhatsApp in 3s...</span></span>
      <a class="hrs-btn" href="#" id="hrsLink" target="_blank" rel="noopener"><svg width="14" height="14" viewBox="0 0 24 24" fill="#fff"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.7 4.8-1.3A10 10 0 1 0 12 2zm5.5 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .1-1.7-.1-.4-.1-.9-.3-1.6-.6-2.8-1.2-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8s.7-2 .9-2.2c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.1.1.3 0 .5l-.4.5-.3.3c-.2.2-.3.4-.1.7.2.3.9 1.4 1.9 2.3 1.3 1.1 2.3 1.5 2.6 1.6.3.1.5.1.7-.1l.9-1c.2-.2.4-.2.6-.1l1.9.9c.3.2.5.2.5.4.1.1.1.8-.2 1.4z"/></svg>Open now</a>
    </div>
    <div class="statstrip" id="heroStatstrip">
      <div class="statcard"><span class="k">Czechia refusal rate</span><p class="v"><b>4.0%</b> of UK applications refused in 2025, well under the 10.6% UK average and its own 14.2% worldwide</p></div>
      <div class="statcard"><span class="k">One centre, no choice to make</span><p class="v">London is the <b>only</b> UK centre. No Manchester, no Edinburgh, and nothing couriered</p></div>
      <div class="statcard"><span class="k">Who decides</span><p class="v"><b>London, always.</b> The Embassy decides every UK case, in the same city you applied in</p></div>
    </div>
    <div class="statDots" id="heroStatDots"><span class="on"></span><span></span><span></span></div>
  </div></div>
  <div class="barwrap bar-e2">
    <svg viewBox="0 0 620 100" preserveAspectRatio="none"><path id="slotWave" d="M0,0 H560 C500,28 520,76 460,100 H0 Z" fill="#E2F1EE"/></svg>
    <div class="wrap barcontent">
      <div class="side left">
        <div class="slotring" id="slotRing"><span id="slotCount">7</span></div>
        <span class="t">Czechia slots<br><b>open right now</b></span>
        <small class="miniDisc"><span class="dOnly">24/7 slot watch: we check every centre round the clock, day or night. The moment a slot opens, we notify you and move to secure it, together.</span><span class="tOnly">24/7 slot watch, every centre, day and night. The moment one opens, we notify you and move fast.</span><span class="mOnly">24/7 slot watch. The moment one opens, we move fast.</span></small>
      </div>
      <div class="slotTiles">
        <div class="slotTile"><b>5</b><span>Yesterday</span></div>
        <div class="slotTile"><b>6.2</b><span>7-day avg</span></div>
      </div>
      <div class="side right"><span class="n">⏱ <b id="resetTimer">13h 57m</b></span><span class="t">until today's<br>pool refreshes</span><a class="btn" href="#hubFormCta" onclick="document.getElementById('hubPhone').focus();return true;">Book Czechia slots →</a></div>
    </div>
  </div>
</section>

<!-- ===================== SECTION 2: CENTRES & PROCESS (N3 + F5, locked) ===================== -->
<section class="sec2"><div class="wrap">

  <div class="pagegridN3">
    <div class="colLeftN3">
      <p class="eyebrow">Centres &amp; process &middot; Czechia</p>
      <h2>How appointment booking works for Czechia</h2>
      <p class="lede">One VFS centre takes UK applications and it is in London, which makes this the simplest country we cover to choose and the hardest to reach. There is no Manchester or Edinburgh option and nothing is couriered, because London is where the decision is made anyway. Here's the walkthrough, start to finish.</p>
      <a class="btn" href="https://wa.me/447882747584?text=Hi%20Beyond%20Passports%2C%20I%20need%20Czechia%20appointment." target="_blank" rel="noopener">I need Czechia appointment →</a>
    </div>
    @include('partials.appointment-centres', ['slug' => 'czechia'])
  </div>

  <div class="railrowF5">
    <p class="railHeadT4">The walkthrough</p>
    {{-- The step rail is rendered here, server side, and NOT built by JavaScript.
     It used to be an empty div filled by innerHTML from the STEPS array further
     down, which meant six steps of real content on every hub were missing from the
     served HTML. A static fetch saw nothing, which is how an audit came to report a
     warning as absent when it was on the page. STEPS is still emitted for the mobile
     tracker, from this same array, so the two cannot drift apart. --}}
{{-- One line, and it must stay one line.

     Blade pulls raw PHP blocks out with a regex BEFORE it compiles directives or strips
     comments, and that regex pairs the first block-opener it finds with the first
     block-closer. This file already opens with a single-line php directive for $__a, so
     writing the steps as an opener/closer block paired with THAT instead, swallowed about
     126 lines of HTML into one PHP block, and 500'd all sixteen hubs.

     view:cache does not catch it: Blade compiles happily and only PHP rejects the result
     at render time, so the templates cache successfully and every page then dies.

     Single-line keeps the file free of any block-closer, so the pairing cannot happen.
     Note this comment deliberately avoids writing those two directive names out: the
     extraction runs before comments are removed, so even a comment mentioning them
     re-creates the hazard. Keep it that way. --}}
@php($__steps = [['st' => 'London, the only centre', 'sd' => 'No Manchester, no Edinburgh. Far away? Price the mobile biometrics option before booking travel.'], ['st' => 'Check it is Czechia', 'sd' => 'Prague is a rail hub, so an even split with Vienna or Dresden can belong to another country.'], ['st' => 'Secure your slot', 'sd' => 'Batches land on weekday mornings without notice, applicant-reported. Cancellations fill the gaps.'], ['st' => 'Appointment Day', 'sd' => 'Bring the printed QR confirmation. Only you go in, and arriving late forfeits the slot and the fee.'], ['st' => 'Processing', 'sd' => '15 days typically, up to 45 if the file needs deeper checks. Nothing is couriered anywhere.'], ['st' => 'Outcome', 'sd' => 'Collect or courier. Refused? 15 days to appeal via the Embassy, then 30 more to a Czech court.'],])
<div class="stepsrailF5" id="stepsF5">
  @foreach ($__steps as $__i => $__s)
  <div class="stepF5"><div class="sq">{{ $__i + 1 }}</div><p class="st">{{ $__s['st'] }}</p><p class="sd">{{ $__s['sd'] }}</p></div>
  @endforeach
</div>
    <div class="s2TrackM2" id="s2TrackM2">
      <div class="lbl"><b>The walkthrough</b><span id="s2m2StageText">Step 1 of 6</span></div>
      <div class="s2segsM2" id="s2segsM2"></div>
      <div class="s2nowM2" id="s2nowM2"></div>
    </div>
    <div class="ctaQ2">
      <div class="av"><img loading="lazy" decoding="async" src="https://beyondpassports.co.uk/assets/img/team/lena-vogel-germany-lead.jpg" alt="Sarah Whitmore"></div>
      <p class="status">Online now</p>
      <p class="ti">Ask Sarah</p>
      <a class="btn" href="https://wa.me/447882747584?text=Hi%20Beyond%20Passports%2C%20I%20need%20visa." target="_blank" rel="noopener">I need visa →</a>
      <p class="fine">Sarah replies within 30 min</p>
    </div>
  </div>

</div></section>

<!-- ===================== SECTION 3: DOCUMENTS CHECKLIST (HH6, locked) ===================== -->
<section class="sec3"><div class="wrap">
  <div class="pagegridHH6">
    <div class="colLeftHH6">
      <p class="eyebrow">Documents &middot; Czechia</p>
      <h2>What documents do I need to send you?</h2>
      <p class="lede">We'll make sure everything's submitted in the right order.</p>
      <div class="sidebarBase">
        <div class="sbRow">
          <div class="ringcol">
            <div class="ringwrap">
              <svg width="88" height="88" viewBox="0 0 96 96">
                <circle cx="48" cy="48" r="42" fill="none" stroke="#e3e8ef" stroke-width="9"/>
                <circle id="ringHH6" cx="48" cy="48" r="42" fill="none" stroke="#155E7A" stroke-width="9" stroke-linecap="round" stroke-dasharray="263.9" stroke-dashoffset="263.9"/>
              </svg>
              <span class="pct" id="pctHH6">0%</span>
            </div>
            <p class="lab" id="progTxHH6">0 of 9 ready</p>
          </div>
          <div class="catcol">
            <p id="labMirrorHH6"></p>
            <div id="catsHH6"></div>
          </div>
        </div>
        <div class="ctaWrapHH6" style="margin-top:18px;padding-top:16px;border-top:1px solid var(--paper-edge)">
          <a id="ctaHH6" class="btn btn--ghost" style="width:100%;margin-top:0;text-align:center" href="https://wa.me/447882747584?text=Hi%20Beyond%20Passports%2C%20I%20need%20Czechia%20application%20done%20-%200%20of%209%20documents%20ready%20so%20far." target="_blank" rel="noopener">I need Czechia application done →</a>
        </div>
      </div>
    </div>
    <div class="sliderBase">
      <div id="stackWrapHH6">
        <div class="viewportHH6" id="viewportHH6">@include('partials.appointment-documents')</div>
        <div class="navBase">
          <button id="prevHH6">‹</button>
          <div class="dotsBase" id="dotsHH6"></div>
          <button id="nextHH6">›</button>
        </div>
        <p class="autoHintHH">Auto-rotating &middot; hover to pause</p>
      </div>
      <a class="xd3" href="/schengen-visa-refused-uk/czechia/">
        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path fill="#9A5B13" d="M12 3.3 1.9 20.7h20.2L12 3.3Zm0 5.2c.6 0 1 .5 1 1.1l-.3 4.3a.7.7 0 0 1-1.4 0l-.3-4.3c0-.6.4-1.1 1-1.1Zm0 7.3a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2Z"/></svg>
        <span class="tx"><b>Most refusals start here, in the paperwork.</b> The paperwork mistakes that get Czechia visas refused at this stage &rarr;</span>
      </a>
    </div>
  </div>
</div></section>

<!-- ===================== SECTION 4: PROCESSING TIME (X5, locked) ===================== -->
<section class="sec4">
  <div class="waveWrapX1">
    <svg viewBox="0 0 620 100" preserveAspectRatio="none"><path d="M0,0 H560 C500,28 520,76 460,100 H0 Z" fill="#E2F1EE"/></svg>
    <div class="wrap barcontent waveContentX5">
      <div class="leftX5">
        <span class="eb">Czechia processing after appointment</span>
        <h3>How long it takes after biometrics</h3>
        <p>Decision rests with Czechia's consulate, not VFS and not us, within up to 45 days under EU law.</p>
      </div>
      <div class="procBarM3"><i class="a"></i><i class="b"></i><i class="c"></i></div>
      <div class="statsColsV1">
        <div class="colV1">
          <span class="k">Typical</span>
          <span class="n">15 <span>days</span></span>
          <span class="f">Most applicants</span>
        </div>
        <div class="colV1">
          <span class="k">Extended up to</span>
          <span class="n">45 <span>days</span></span>
          <span class="f">Needs more scrutiny</span>
        </div>
        <div class="colV1">
          <span class="k">Urgent</span>
          <span class="n">0 <span>delay</span></span>
          <span class="f">Justified urgent cases</span>
        </div>
      </div>
      <div class="waveNoteV1"><b>Why processing takes longer?</b><small>EU Visa Code Art. 23 sets a 15-day decision period, extendable to a maximum of 45 days for cases needing further scrutiny.</small></div>
    </div>
  </div>
</section>

<!-- ===================== SECTION 5: SLOT-RELEASE INTELLIGENCE (W4, locked) ===================== -->
<section class="sec5" id="slot-release"><div class="wrap">
  <div class="pagegridW4">
    <div class="headW4">
      <p class="eyebrow">Czechia slot availability trends</p>
      <h2>Practical tips: the 15th is the date that matters</h2>
      <p class="lede">Czechia publishes no release schedule, so unlike a few countries we cover there is no official date to work back from. What applicants consistently report is batches appearing on weekday mornings without announcement, with cancellations trickling back in between. The upside of a single centre is that there is only one calendar to watch.</p>
      <a class="btn" href="https://wa.me/447882747584?text=Hi%20Beyond%20Passports%2C%20I%20need%20Czechia%20appointment." target="_blank" rel="noopener">I need Czechia appointment →</a>
    </div>
    <div>
      <div class="answerBannerM2">
        <span class="k">Best window</span>
        <span class="big">The 13th to the 19th</span>
        <span class="sub">When batches are most often reported</span>
      </div>
      <div class="heatmapW4">
        <div class="cellW4 lvl0"><span class="dow">1&ndash;6</span><span class="pc">Quiet</span></div>
        <div class="cellW4 lvl1"><span class="dow">7&ndash;12</span><span class="pc">Watch</span></div>
        <div class="cellW4 lvl4"><span class="dow">13&ndash;15</span><span class="pc">Batch</span></div>
        <div class="cellW4 lvl4"><span class="dow">16&ndash;19</span><span class="pc">Batch</span></div>
        <div class="cellW4 lvl1"><span class="dow">20&ndash;24</span><span class="pc">Scraps</span></div>
        <div class="cellW4 lvl0"><span class="dow">25&ndash;28</span><span class="pc">Quiet</span></div>
        <div class="cellW4 lvl0"><span class="dow">29&ndash;31</span><span class="pc">Quiet</span></div>
      </div>
      <div class="hourstripV3" style="margin-top:16px">
        <p class="labV3">Within a release day, by hour (UK time) <span class="pendingTag">Applicants report</span></p>
        <div class="hourrowV3">
          <div class="hcell lvl1"></div><div class="hcell lvl0"></div><div class="hcell lvl0"></div><div class="hcell lvl0"></div><div class="hcell lvl0"></div><div class="hcell lvl0"></div>
          <div class="hcell lvl2"></div><div class="hcell lvl0"></div><div class="hcell lvl1"></div><div class="hcell lvl0"></div><div class="hcell lvl4"></div><div class="hcell lvl4"></div>
        </div>
        <div class="hourlabelsV3"><span>12</span><span>2</span><span>4</span><span>6</span><span>8</span><span>10</span><span>12</span><span>2</span><span>4</span><span>6</span><span>8</span><span>10</span></div>
      </div>
    </div>
  </div>
  <div class="statstripW2">
    <div class="statcardLight"><span class="k">Set a reminder</span><p class="v">Mid-month, <b>the 13th to the 19th</b>, evenings most often</p></div>
    <div class="statcardLight"><span class="k">Move fast</span><p class="v">A batch can be <b>gone within hours</b>, so book the moment you see one</p></div>
    <div class="statcardLight"><span class="k">Between batches</span><p class="v">A cancelled slot returns to the calendar <b>immediately</b></p></div>
    <div class="statcardLight"><span class="k">Use the app</span><p class="v">Short-stay booking is <b>app only</b>, the website is for long-stay visas</p></div>
  </div>
</div></section>

<!-- ===================== SECTION 6: VERIFIED TRUST BLOCK (P3, locked) ===================== -->
<section class="sec6"><div class="wrap">
  <div class="pagegridM2">
    <div class="headM2">
      <p class="eyebrow">Verified across all platforms</p>
      <h2>Where can I verify?</h2>
      <p class="lede">Our Trustpilot score, our ICO registration, our Companies House filing, all independently verifiable. Check yourself.</p>
    </div>
    <div class="showcaseP3">
      <div class="itemP3">
        <span class="logowrapP3"><img src="{{ $__a }}trustpilot-logo.svg" alt="Trustpilot"><span class="tickP3">✓</span></span>
        <span class="capP3"><b>4.6 / 5</b>21 reviews</span>
        <a class="verlink" href="https://www.trustpilot.com/review/beyondpassports.co.uk" target="_blank" rel="noopener">Verified →</a>
      </div>
      <div class="itemP3">
        <span class="logowrapP3"><img src="{{ $__a }}ico-logo.svg" alt="ICO"><span class="tickP3">✓</span></span>
        <span class="capP3"><b>ZC197159</b>data protection</span>
        <a class="verlink" href="https://ico.org.uk/ESDWebPages/Entry/ZC197159" target="_blank" rel="noopener">Verified →</a>
      </div>
      <div class="itemP3">
        <span class="logowrapP3 chP3"><img src="{{ $__a }}govuk-crest.svg" alt="Companies House">Co. House<span class="tickP3">✓</span></span>
        <span class="capP3"><b>17331903</b>Beyond Passports Ltd</span>
        <a class="verlink" href="https://find-and-update.company-information.service.gov.uk/company/17331903" target="_blank" rel="noopener">Verified →</a>
      </div>
    </div>
  </div>
</div></section>

<!-- ===================== SECTION 7: APPOINTMENT-SPECIFIC FAQ (real .tr-faqpanel site component, verified against /tour-packages, locked) ===================== -->
<section class="tr-sec"><div class="wrap">
  <div class="sec-head"><p class="eyebrow">Questions</p><h2>Questions people ask</h2></div>
  <div class="tr-faqpanel"><div class="tr-faqd">
    <details open><summary>When's the best time to check for a slot?</summary><p>Weekday mornings, and we would rather be honest that this one is less precise than some. Czechia publishes no release schedule, so unlike a few countries we cover there is no official date to work back from. What applicants consistently report is that batches appear on weekday mornings without announcement, and that cancellations trickle back in between.</p><p>The practical approach is to check often rather than to wait for a particular day, and to have everything ready before you start looking, because a batch can be gone the same morning. There is only one calendar to watch, which at least makes the checking simpler than it is elsewhere.</p></details>
    <details><summary>Is there a paid way to get a faster Czechia appointment slot?</summary><p>Not a faster one, but there is a paid way to skip the journey, which for this country is the question people actually mean. VFS sells the usual counter extras and none of them affects the decision, which belongs to the Embassy.</p><p>What does exist is On Demand Mobile Biometrics, where VFS staff come to you instead, currently &pound;175 per applicant on top of the normal fees. For a single applicant in London it makes little sense. For a family in Scotland or the north, where the alternative is several return fares and possibly a night in a hotel, it can genuinely work out cheaper, and it is the only way around the fact that London is the only centre. The VFS service fee itself is &euro;26.20 and everyone pays it.</p></details>
    <details><summary>How far in advance of my trip should I book?</summary><p>15 working days before travel is the legal minimum and you can apply up to 6 months ahead. Six to eight weeks is comfortable. Two things can add time here specifically. If a host is inviting you, their <b>Pozv&aacute;n&iacute;</b> has to be verified and stamped by the Czech Foreign Police before it is sent to you, which is not instant and is not within their control. And if travelling to London is difficult, arranging the mobile biometrics service takes its own lead time. Both are worth starting earlier than feels necessary.</p></details>
    <details><summary>Can my children or other family members book the same appointment?</summary><p>No, every applicant including children needs their own slot and own set of documents. Book slots as close together as the centre allows so your family travels to London, Manchester or Edinburgh in one trip, not several.</p></details>
    <details><summary>What documents do I actually need?</summary><p>The standard Schengen set, plus one Czech-specific document if someone else is paying for your trip. On funds you either show your own, which is assessed at roughly &euro;62 a day, about 1,565 koruna, or a host in Czechia provides a <b>Pozv&aacute;n&iacute;</b>.</p><p>That is not an ordinary letter. It is an official invitation your host applies for and which the Czech Foreign Police verify and stamp, and the original stamped document has to be submitted, not a scan or a copy. It stays valid for six months. If you have seen another country's host letter described on this site, do not assume they work the same way, because this one is verified by the police before it reaches you and that takes time your host needs to allow for.</p><p>Insurance is the usual &euro;30,000 covering the four standard risks across the Schengen Area. The familiar traps apply: a policy with a large excess, or a generic bank account travel benefit that does not actually name the Schengen Area, is the single most common reason a file is handed back.</p></details>
    <details><summary>What do I actually bring on the day, versus the full document list?</summary><p>Your passport, the appointment confirmation, and originals plus photocopies of everything. If a host is supporting you, bring the original stamped Pozv&aacute;n&iacute;, because a photocopy of it is not accepted and you will have travelled to London for nothing. If you are funding the trip yourself, bring the evidence that covers roughly &euro;62 a day for the length of the stay. The VFS service fee is payable at the centre.</p></details>
    @include('partials.appointment-vis-reuse', ['consequence' => 'Whether it also saves you the trip is set by the consulate and its UK operator rather than by EU law, and it really does differ: some countries let repeat applicants submit by post or through a representative, others want everyone at the counter. We will check what applies to your case rather than guess.'])
    <details><summary>How long after my appointment until I hear back?</summary><p>15 calendar days for most applicants, extendable to 45 under EU Visa Code Art. 23 where a file needs deeper checks. The Embassy of Czechia in London decides every UK application after the routine background checks, so the centre you choose affects courier time and nothing else. If it goes against you, Czechia has a genuine two-stage appeal rather than one, which is the next answer.</p></details>
    <details><summary>I'm in Scotland or the north: which centre do I use?</summary><p>London, and we would rather say that plainly than dress it up. Czechia is the only country we cover with a single UK centre, so there is no Edinburgh option and no Scottish alternative to compare it against. The Czech consulate in Manchester takes no visa applications either, which rules out the obvious halfway point.</p><p>The real alternative is not a different centre, it is not going to one. VFS runs a paid service called On Demand Mobile Biometrics, where their staff travel to you and take the biometrics at your home or office, currently &pound;175 per applicant on top of the usual fees. For a family, or for anyone whose return trip to London would cost most of that anyway, it is worth pricing properly rather than dismissing. Ask us and we will work out which way round is cheaper for your group.</p></details>
    <details><summary>Can I move my appointment to a centre nearer me?</summary><p>There is nothing to switch between, which is the short answer for Czechia specifically. London is the only UK centre, so a booking can be moved to a different date but never to a different place.</p><p>If the problem is the journey rather than the date, the On Demand Mobile Biometrics service covered above is the only way to avoid it, and it has to be arranged with VFS rather than swapped into afterwards. Tell us before you book if travelling to London is the difficult part, because it changes which route we set up for you from the start.</p></details>
    <details><summary>Can I reschedule my appointment?</summary><p>There is a self-service reschedule link in your VFS booking, and that much is certain. What we cannot tell you from public sources is the exact cutoff, or whether the VFS service fee comes back if you cancel outright, which for Czechia is &euro;26.20, because VFS publishes those terms per country behind a live booking session rather than on a readable page. We are not going to borrow another country's cutoff and present it as Czechia's, since those contracts differ and that is exactly how wrong advice spreads. Read the terms on the payment confirmation screen before you pay, and tell us before cancelling so we can work it through with you. The one thing not at risk is the government fee, which for Czechia is paid at the counter rather than online.</p></details>
    <details><summary>I'm visiting more than one Schengen country. Can I still apply to Czechia?</summary><p>Only if Czechia is where you will spend the most nights. That part is the ordinary Schengen rule and it applies here exactly as everywhere else.</p><p>What makes Czechia worth double checking is that Prague is unusually well connected by rail, so multi country trips built around it are common and the balance of nights often ends up closer than people expect. Where the nights are genuinely equal, the deciding factor becomes your first point of entry into the Schengen Area, which is covered in its own answer above. Send us the full itinerary and we will work out which country it belongs to.</p></details>
    <details><summary>Can I apply at the Czech Embassy instead of VFS?</summary><p>Only if you fall into one of a few specific categories, and the first one is narrower than it sounds. It covers family members of EU, EEA and Swiss nationals who are exercising free movement rights, which is not the same thing as being married to a British citizen. A British spouse only brings you into this route if they also hold EU, EEA or Swiss nationality and are exercising those rights. The other categories are diplomatic and service passport holders, official delegations, and genuinely urgent humanitarian cases.</p><p>If it does apply, it is worth having, because the government fee is waived on that route. It runs by email request rather than a public calendar. For everyone else the application belongs at VFS in London, and that includes ordinary tourism and ordinary family visits. Ask us before you email anyone, because this is the rule we get asked to check most often and the answer is frequently not what people expect.</p></details>
    <details><summary>How do Czechia's refusal odds compare?</summary><p>Favourably, with one number worth putting in context rather than hiding. Czechia refused 4.0% of UK applications in 2025, against a 10.6% average across all Schengen countries from the UK, and well under its own 14.2% worldwide rate. Applying from the UK is a stronger position than applying from most places.</p><p>The figure did double year on year, from 1.9%. In absolute terms that is 65 refusals becoming 105 across 2,634 decisions. Doubling sounds like a change of policy and forty extra refusals across a year is not one, so both halves belong in the same sentence. At this sample size a modest swing moves the percentage noticeably, and the direction of travel matters less than the fact that better than nine in ten UK applications still succeed.</p></details>
    <details><summary>I'm adding Vienna, Dresden or Krak&oacute;w by train. Does that change anything?</summary><p>Possibly, and this is the one most people get wrong on a Czech application. The rule is that you apply to wherever you will spend the most nights, and if the nights are equal, to wherever you first enter the Schengen Area. Prague is where nearly every direct UK flight lands, which makes it feel like the obvious answer.</p><p>The catch is that Prague is also an excellent railway hub. Dresden, Vienna, Krak&oacute;w and Bratislava are all comfortable train rides, often faster and cheaper than flying, so it is very easy to book a trip that is really two or three countries with Prague as the way in. On an even split, Czechia is only the right consulate if Prague is genuinely your first Schengen entry rather than just a convenient connection. Send us the whole itinerary, flights and trains, and we will tell you which country it belongs to before you pay anyone.</p></details>
    <details><summary>How long do I have to appeal, and what does it cost?</summary><p>15 calendar days from notification, and Czechia has a genuine two-stage route. You file at the Embassy in London, which forwards it to the Ministry of Foreign Affairs in Prague, normally within five working days, and the ministry then has up to 60 days to decide. The fee is around &euro;80, waived for qualifying EU family members, and it must be written in Czech. If Prague upholds the refusal you have a further 30 days to take it to a Czech regional court.</p><p>That shape rhymes with Croatia's two-stage path but the fee and the forwarding step are different, so do not assume anything carried over from another country's page. As always, an appeal takes months, and where a trip is close a corrected fresh application is usually the faster route. The 15-day window closes quietly, so tell us the day a refusal arrives.</p></details>
    <details><summary>What if I'm refused?</summary><p>You get 100% of your service fee back, or a free next application, your choice. Government fees are excluded and we never guarantee a decision.</p></details>
    <details><summary>Something's gone wrong with my booking: who do I talk to?</summary><p>Message us directly on WhatsApp or call the UK team. A real person, not a ticket queue.</p></details>
  </div></div>
</div></section>

<!-- ===================== SECTION 8: TRANSPARENT PRICING (real .tier/.tiers site component, live figures verified on France/Germany gold LPs, locked) ===================== -->
<section class="pricesec"><div class="wrap">
  <div class="sec-head"><p class="eyebrow">Pricing</p><h2>Our services fee, for application support</h2></div>
  <div class="tiers">
    <div class="tier">
      <p class="name">Just the appointment</p>
      <div class="price">£49<small> one-off</small></div>
      <p class="qline">Find an Appointment</p>
      <ul>
        <li><span class="chk">✓</span>Book an appointment at the right centre</li>
        <li><span class="chk">✓</span>WhatsApp alert the moment one opens</li>
        <li><span class="chk">✓</span>Full refund if no slot is found</li>
        <li><span class="chk">✓</span>You prepare your own documents</li>
      </ul>
      <a href="https://wa.me/447882747584?text=Hi%20Beyond%20Passports%2C%20I%20want%20the%20%C2%A349%20Slot%20Hunt%20for%20Czechia." class="btn btn--ghost" target="_blank" rel="noopener">Start for £49 →</a>
      <p class="fine">We don't collect the government fee.</p>
    </div>
    <div class="tier feat">
      <span class="badge">Most chosen</span>
      <p class="name">Appointment + documents</p>
      <div class="price">£138<small> total</small></div>
      <p class="qline">£49 to start · £89 for the full service</p>
      <ul>
        <li><span class="chk">✓</span>Everything in Find an Appointment, plus</li>
        <li><span class="chk">✓</span>Named consultant assigned to your case</li>
        <li><span class="chk">✓</span>Every document checked before submission</li>
        <li><span class="chk">✓</span>WhatsApp direct line, reply in 30 min</li>
      </ul>
      <a href="https://wa.me/447882747584?text=Hi%20Beyond%20Passports%2C%20I%20want%20the%20%C2%A3138%20Appointment%20%2B%20Documents%20service%20for%20Czechia." class="btn" target="_blank" rel="noopener">Get started →</a>
      <p class="fine">Complex cases quoted after a free review.</p>
    </div>
    <div class="tier">
      <p class="name">Priority</p>
      <div class="price">£177<small> total</small></div>
      <p class="qline">£49 to start · £128 for the full service</p>
      <ul>
        <li><span class="chk">✓</span>Everything in Full Service, plus</li>
        <li><span class="chk">✓</span>Senior consultant handles it personally</li>
        <li><span class="chk">✓</span>Documents ready within 48 hours</li>
        <li><span class="chk">✓</span>Priority booking, morning and evening</li>
      </ul>
      <a href="https://wa.me/447882747584?text=Hi%20Beyond%20Passports%2C%20I%20want%20the%20%C2%A3177%20Priority%20service%20for%20Czechia." class="btn btn--ghost" target="_blank" rel="noopener">Get Priority help →</a>
      <p class="fine">For speed and peace of mind.</p>
    </div>
  </div>
  <div class="discG4">
    <span class="tx"><b>Family/group/student discounts available</b>Applying with others, or on a student visa? Say so and we'll price it accordingly.</span>
    <a class="btn btn--ghost" href="https://wa.me/447882747584" target="_blank" rel="noopener">Ask about discounts &rarr;</a>
  </div>
  <div class="pricenote" style="background:#f7fafb;border:1px solid var(--paper-edge);border-left:3px solid var(--gold);border-radius:8px;padding:16px 20px;margin-top:30px;font-size:14px;color:#3a4b55;max-width:900px;margin-left:auto;margin-right:auto">
    <p style="margin:0"><strong style="color:var(--navy)">Our service fee is always separate from the government visa fee</strong> (Czechia's consular fee is set in euros: &euro;90 for an adult, &euro;45 for a child aged 6 to 11, free under 6, and &euro;35 for nationals of countries with an EU visa facilitation agreement. It is charged in sterling at a rate the consulate resets monthly against the European Central Bank, so there is no fixed £ price. VFS adds its own service fee of &euro;26.20, the same for everyone and at the one centre. Family members of EU, EEA and Swiss nationals exercising free movement pay no government fee at all, so ask us before assuming you owe it). Refused? 100% of your service fee back, or a free next application, your choice. No guarantee of a decision.</p>
  </div>
</div></section>

<!-- ===================== SECTION 9: VIDEO CALL + WHATSAPP (real .barwrap/.bar-e2/.barcontent full-bleed stat-bar pattern, verbatim from the hero, locked) ===================== -->
<div class="barwrap bar-e2 v4a">
  <svg viewBox="0 0 620 100" preserveAspectRatio="none"><path d="M0,0 H560 C500,28 520,76 460,100 H0 Z" fill="#E2F1EE"/></svg>
  <div class="wrap barcontent">
    <div class="side left">
      <div class="photo"><img loading="lazy" decoding="async" src="https://beyondpassports.co.uk/assets/img/team/lena-vogel-germany-lead.jpg?v=3" alt="Sarah Whitmore, Lead Visa Consultant"></div>
      <div class="who"><b>Get free Czechia appointment advice</b><span>Sarah replies within 30 min</span></div>
    </div>
    <div class="side right">
      <div class="acts">
        <a href="https://wa.me/447882747584" class="wa"><svg viewBox="0 0 24 24" fill="#fff"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.7 4.8-1.3A10 10 0 1 0 12 2zm5.5 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .1-1.7-.1-.4-.1-.9-.3-1.6-.6-2.8-1.2-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8s.7-2 .9-2.2c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.1.1.3 0 .5l-.4.5-.3.3c-.2.2-.3.4-.1.7.2.3.9 1.4 1.9 2.3 1.3 1.1 2.3 1.5 2.6 1.6.3.1.5.1.7-.1l.9-1c.2-.2.4-.2.6-.1l1.9.9c.3.2.5.2.5.4.1.1.1.8-.2 1.4z"/></svg>Message on WhatsApp</a>
        <a href="https://calendly.com/beyondpassports/30min" class="cal"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 10.8a15.5 15.5 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24 11.4 11.4 0 0 0 3.6.58 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .58 3.6 1 1 0 0 1-.25 1l-2.2 2.2z"/></svg>Book a free call</a>
      </div>
    </div>
  </div>
</div>

<!-- ===================== SECTION 10: REAL TESTIMONIALS (V3-G layered-card auto-carousel, heading left of it, real Trustpilot TrustBox embed, locked) ===================== -->
<section class="tmsec"><div class="wrap">
  <div class="tmSplit">
    <div class="sec-head tmSplit-head"><p class="eyebrow">Trusted by UK travellers</p><h2>Our satisfied customers</h2><p class="tmSplit-desc">Every review here is shared with the traveller's consent and anonymised.</p><p style="margin:20px 0 0"><a style="font-weight:700;color:var(--cta);text-decoration:none" href="/reviews">Read more reviews →</a></p>
      <div class="tprp-write-wrap" style="padding-top:18px;border-top:1px solid var(--paper-edge)">
        <div class="trustpilot-widget" data-locale="en-GB" data-template-id="56278e9abfbbba0bdcd568bc" data-businessunit-id="6a399ad11e7ab73189428ce3" data-style-height="52px" data-style-width="100%">
          <a href="https://www.trustpilot.com/review/beyondpassports.co.uk?utm_source=beyondpassports&utm_medium=website&utm_campaign=reviews_page" target="_blank" rel="noopener">Trustpilot</a>
        </div>
      </div>
    </div>
    <div class="tmSplit-car">
      <div class="carWrap">
        <div class="carStack" id="carStack" tabindex="0" role="region" aria-roledescription="carousel" aria-label="Traveller testimonials">
          <!-- cards injected by JS -->
        </div>
        <div class="carDots" id="carDots" role="tablist" aria-label="Choose testimonial"></div>
        <p class="carPause" id="carPauseLabel"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><span id="carPauseText">Auto-advances every 5s &middot; hover to pause</span></p>
      </div>
    </div>
  </div>
</div></section>

{{-- The layout exposes no scripts stack, so the page's own scripts stay with
     its markup, after the content they drive. --}}

<script>
var NATS = ["Indian","Pakistani","Nigerian","Zimbabwean","Egyptian","Algerian","Nepalese","Other nationality"];
var STATUSES = ["Skilled Worker visa","Student / Graduate visa","Family / Dependent visa","ILR / Settled status"];
document.getElementById('natSelect').innerHTML = NATS.map(function(n){ return '<option>'+n+'</option>'; }).join('');
document.getElementById('statusSelect').innerHTML = STATUSES.map(function(s){ return '<option>'+s+'</option>'; }).join('');

(function(){
  var el = document.getElementById('resetTimer');
  if (!el) return;
  var ring = document.getElementById('slotRing');
  var PERIOD_MS = 24*3600*1000;
  var target = Date.now() + (13*60+57)*60*1000;
  function tick(){
    var ms = target - Date.now();
    if (ms < 0) ms = 0;
    if (ring) {
      var elapsedPct = Math.max(0, Math.min(100, (1 - ms/PERIOD_MS) * 100));
      ring.style.setProperty('--pct', elapsedPct.toFixed(1)+'%');
    }
    var h = Math.floor(ms/3600000);
    var m = Math.floor((ms%3600000)/60000);
    el.textContent = h+'h '+m+'m';
  }
  tick();
  setInterval(tick, 30000);
})();

(function(){
  // Dynamic availability colour: green >=5 slots, amber 2-4, red 0-1.
  // Call window.setSlotAvailability(n) whenever the real slot count updates.
  var wave = document.getElementById('slotWave');
  var ring = document.getElementById('slotRing');
  var countEl = document.getElementById('slotCount');
  if (!wave || !ring || !countEl) return;
  var BANDS = [
    {min:5, ringC:'#2f8f5b', waveC:'#DCF3E4'},
    {min:2, ringC:'#cf8a2b', waveC:'#FBEAD2'},
    {min:0, ringC:'#c0492f', waveC:'#FAE0DC'}
  ];
  window.setSlotAvailability = function(n){
    var band = BANDS.find(function(b){ return n >= b.min; }) || BANDS[BANDS.length-1];
    ring.style.setProperty('--ring-c', band.ringC);
    wave.setAttribute('fill', band.waveC);
    countEl.textContent = n;
    // capsule markup lives later in the DOM, so re-query fresh rather than caching
    var capRing = document.getElementById('stickyRing');
    var capCount = document.getElementById('stickyCount');
    if (capRing) capRing.style.setProperty('--ring-c', band.ringC);
    if (capCount) capCount.textContent = n;
  };
  window.setSlotAvailability(parseInt(countEl.textContent, 10) || 0);
})();

var STEPS = @json($__steps);

/* ===== Mobile-only (<=640px): "M2" tab switcher over the 3 cardN3 cards +
   slim progress tracker replacing the step rail, reusing STEPS above. ===== */
(function(){
  var tabs = document.getElementById('s2TabsM2');
  if (!tabs) return;
  var cards = document.querySelectorAll('.centregridN3 .cardN3');
  tabs.querySelectorAll('[data-s2m2tab]').forEach(function(tab){
    tab.addEventListener('click', function(){
      tabs.querySelectorAll('[data-s2m2tab]').forEach(function(t){ t.classList.remove('on'); });
      tab.classList.add('on');
      var idx = tab.getAttribute('data-s2m2tab');
      cards.forEach(function(card, i){ card.classList.toggle('m2hidden', String(i) !== idx); });
    });
  });
  cards.forEach(function(card, i){ card.classList.toggle('m2hidden', i !== 0); });
})();
(function(){
  var segs = document.getElementById('s2segsM2');
  var now = document.getElementById('s2nowM2');
  var stageText = document.getElementById('s2m2StageText');
  if (!segs || !now) return;
  var active = 0;
  function render(){
    segs.innerHTML = STEPS.map(function(s,i){ return '<i class="'+(i<=active?'on':'')+'"></i>'; }).join('');
    stageText.textContent = 'Step ' + (active+1) + ' of ' + STEPS.length;
    now.innerHTML = '<p class="st">'+STEPS[active].st+'</p><p class="sd">'+STEPS[active].sd+'</p>';
  }
  render();
  setInterval(function(){
    active = (active + 1) % STEPS.length;
    render();
  }, 3000);
})();

/* ===== Section 3: documents checklist (HH6 card-behind-card stack) ===== */
var DOCS = @json(\App\Support\AppointmentDocuments::items($__a));
var CATS = ["Identity","Logistics","Funding"];
var CIRC = 2 * Math.PI * 42;
var N = DOCS.length;

function catsHtml(suffix){
  return CATS.map(function(cat){
    var n = DOCS.filter(function(d){ return d.cat===cat; }).length;
    return '<div class="catrow"><div class="nm">'+cat+' <span id="catcnt-'+suffix+'-'+cat+'">0/'+n+'</span></div><div class="track"><div class="fill" id="catfill-'+suffix+'-'+cat+'" style="width:0%"></div></div></div>';
  }).join('');
}
function makeUpdater(suffix, containerSel){
  return function(){
    var totalDone = document.querySelectorAll(containerSel+' .itemBase.done').length;
    var pct = totalDone/DOCS.length;
    document.getElementById('pct'+suffix).textContent = Math.round(pct*100)+'%';
    document.getElementById('progTx'+suffix).textContent = totalDone+' of '+DOCS.length+' ready';
    document.getElementById('ring'+suffix).style.strokeDashoffset = (CIRC*(1-pct)).toFixed(1);
    CATS.forEach(function(cat){
      var items = document.querySelectorAll(containerSel+' .itemBase[data-cat="'+cat+'"]');
      var done = document.querySelectorAll(containerSel+' .itemBase[data-cat="'+cat+'"].done').length;
      document.getElementById('catcnt-'+suffix+'-'+cat).textContent = done+'/'+items.length;
      document.getElementById('catfill-'+suffix+'-'+cat).style.width = Math.round(done/items.length*100)+'%';
    });
    var cta = document.getElementById('cta'+suffix);
    if (cta) {
      cta.textContent = 'I need Czechia application done →';
      if (totalDone === DOCS.length) {
        cta.className = 'btn';
        cta.href = 'https://wa.me/447882747584?text=' + encodeURIComponent("Hi Beyond Passports, I've got all my documents ready - I need Czechia application done.");
      } else {
        cta.className = 'btn btn--ghost';
        cta.href = 'https://wa.me/447882747584?text=' + encodeURIComponent("Hi Beyond Passports, I need Czechia application done - " + totalDone + " of " + DOCS.length + " documents ready so far.");
      }
    }
  };
}
function circDist(idx, cur){
  var d = idx - cur;
  if (d > N/2) d -= N;
  if (d < -N/2) d += N;
  return d;
}
function norm(i){ return ((i % N) + N) % N; }

function wireAutoplay(trackId, cf){
  var slider = document.getElementById(trackId).closest('.sliderBase');
  var track = document.getElementById(trackId);
  var timer = null, hovering = false, started = false;
  function start(){ if (timer) return; timer = setInterval(function(){ cf.autoAdvance(); }, 3200); }
  function stop(){ clearInterval(timer); timer = null; }
  function restart(){ stop(); if (!hovering) start(); }
  slider.addEventListener('mouseenter', function(){ hovering = true; stop(); });
  slider.addEventListener('mouseleave', function(){ hovering = false; if (started) start(); });
  track.addEventListener('click', restart);
  // Don't run the deck (or fill the progress ring) until the visitor actually
  // scrolls this section into view - was previously autoplaying from page load.
  var io = new IntersectionObserver(function(entries){
    entries.forEach(function(e){
      if (e.isIntersecting) { started = true; start(); io.disconnect(); }
    });
  }, {threshold:0.3});
  io.observe(slider);
}

function buildCardStack(suffix, trackId){
  document.getElementById('cats'+suffix).innerHTML = catsHtml(suffix);
  var track = document.getElementById(trackId);
  // The cards are rendered server side by partials.appointment-documents, so this no
  // longer writes to the track. It used to fill it from DOCS via innerHTML, which kept
  // nine items of guidance out of the served HTML entirely.
  var dotsEl = document.getElementById('dots'+suffix);
  dotsEl.innerHTML = DOCS.map(function(_,i){ return '<span data-i="'+i+'"></span>'; }).join('');
  var cards = Array.prototype.slice.call(track.querySelectorAll('.cardFF1'));
  var cur = 0;
  var LEVELS = [
    null,
    { tx: 108, ty: 10, rot: 7,  scale: .91, opacity: 1, z: 5, blur: 2.2, bright: .8, sat: .7 },
    { tx: 200, ty: 18, rot: 13, scale: .83, opacity: 1, z: 4, blur: 5,   bright: .62, sat: .5 },
    { tx: 278, ty: 24, rot: 18, scale: .77, opacity: 1, z: 3, blur: 8,   bright: .46, sat: .35 },
    { tx: 345, ty: 30, rot: 23, scale: .72, opacity: 1, z: 2, blur: 11,  bright: .32, sat: .2 }
  ];
  // Desktop keeps the original asymmetric 2-left/4-right fan (7 cards visible).
  // Tablet matches the T1 preview's symmetric 2+2 fan (5 cards), mobile the M9
  // preview's 1+1 (3 cards). Evaluated per layout() call so it follows viewport
  // changes rather than freezing at the width the deck was built at.
  function isMobileDeck(){ return window.matchMedia('(max-width:640px)').matches; }
  function isTabletDeck(){ return window.matchMedia('(min-width:641px) and (max-width:900px)').matches; }
  function leftMax(){ return isMobileDeck() ? 1 : 2; }
  function rightMax(){ return isMobileDeck() ? 1 : (isTabletDeck() ? 2 : 4); }
  var LEFT_MAX = 2, RIGHT_MAX = 4;
  var rightEdgeLv = LEVELS[RIGHT_MAX], leftEdgeLv = LEVELS[LEFT_MAX];
  var rightExtent = rightEdgeLv.tx + (132*rightEdgeLv.scale)/2;
  var leftExtent = -(leftEdgeLv.tx + (132*leftEdgeLv.scale)/2);
  var centerShift = (rightExtent + leftExtent)/2;
  function layout(){
    cards.forEach(function(el, idx){
      var dist = circDist(idx, cur);
      var ad = Math.abs(dist);
      var sgn = dist === 0 ? 0 : (dist > 0 ? 1 : -1);
      var tx, ty, rot, scale, opacity, z, pe, filter;
      if (ad === 0) {
        tx = 0; ty = 0; rot = 0; scale = 1.14; opacity = 1; z = 6; pe = 'auto'; filter = 'none';
      } else {
        var cap = sgn < 0 ? leftMax() : rightMax();
        if (ad <= cap) {
          var level = LEVELS[ad];
          tx = sgn*level.tx; ty = level.ty; rot = sgn*level.rot; scale = level.scale;
          z = level.z;
          pe = ad === 1 ? 'auto' : 'none';
          opacity = level.opacity;
          filter = 'blur('+level.blur+'px) brightness('+level.bright+') saturate('+level.sat+')';
        } else {
          // exiting past the edge of the fan — asymmetric on purpose:
          // right side exits OUTWARD (slides further away, shrinking as it recedes)
          // left side exits INWARD (slides back toward centre, shrinking as if sucked into the stack)
          var capLevel = LEVELS[cap];
          var past = Math.min(ad - cap, 3);
          if (sgn > 0) {
            tx = capLevel.tx + past*70;
            ty = capLevel.ty + past*6;
            rot = capLevel.rot + past*5;
          } else {
            tx = -Math.max(capLevel.tx - past*80, 0);
            ty = capLevel.ty - past*6;
            rot = -Math.max(capLevel.rot - past*6, 0);
          }
          scale = Math.max(capLevel.scale - past*.08, .4);
          z = 1;
          pe = 'none';
          opacity = 0;
          filter = 'blur('+(capLevel.blur+past*2)+'px) brightness('+Math.max(capLevel.bright-past*.08,0)+') saturate('+Math.max(capLevel.sat-past*.08,0)+')';
        }
      }
      el.style.transform = 'translate(-50%,-50%) translateX('+tx+'px) translateY('+ty+'px) rotate('+rot+'deg) scale('+scale+')';
      el.style.opacity = opacity;
      el.style.zIndex = z;
      el.style.pointerEvents = pe;
      el.style.filter = filter;
      el.style.boxShadow = ad === 0 ? '0 22px 46px -16px rgba(11,31,46,.55), 0 0 0 3px rgba(255,255,255,.9), 0 0 0 7px rgba(21,94,122,.35)' : 'none';
    });
    Array.prototype.forEach.call(dotsEl.children, function(d,i){ d.classList.toggle('on', i===norm(cur)); });
  }
  var stackWrap = document.getElementById('stackWrap'+suffix);
  if (stackWrap) stackWrap.style.transform = 'translateX('+(-centerShift)+'px)';
  // Fan width is breakpoint-dependent (see rightMax) and layout() otherwise only
  // runs on navigation - re-run it when the viewport crosses the mobile
  // breakpoint so the fan doesn't stay stuck at the width it was built at.
  window.matchMedia('(max-width:640px)').addEventListener('change', function(){ layout(); });
  window.matchMedia('(max-width:900px)').addEventListener('change', function(){ layout(); });
  function goto(p){ cur = norm(p); layout(); }
  var updater = makeUpdater(suffix, '#'+trackId);
  track.addEventListener('click', function(e){
    var item = e.target.closest('.itemBase'); if (!item) return;
    var idx = Number(item.dataset.i);
    if (idx !== norm(cur)) { goto(idx); return; }
    item.classList.toggle('done');
    updater();
    if (item.classList.contains('done')) setTimeout(function(){ goto(cur+1); }, 450);
  });
  document.getElementById('prev'+suffix).addEventListener('click', function(){ goto(cur-1); });
  document.getElementById('next'+suffix).addEventListener('click', function(){ goto(cur+1); });
  Array.prototype.forEach.call(dotsEl.children, function(d){
    d.addEventListener('click', function(){ goto(Number(d.dataset.i)); });
  });
  cards.forEach(function(el){ el.style.transition = 'transform .45s cubic-bezier(.22,.61,.36,1), opacity .4s ease, filter .4s ease, box-shadow .4s ease'; });
  layout();
  // Auto-select: before each automatic rotation, mark the current front card
  // as done (same effect as a manual click), then advance — so progress fills
  // itself in as the deck plays, same 450ms pause the manual click uses.
  function autoAdvance(){
    var idx = norm(cur);
    var item = track.querySelector('.itemBase[data-i="'+idx+'"]');
    if (item && !item.classList.contains('done')) {
      item.classList.add('done');
      updater();
      setTimeout(function(){ goto(cur+1); }, 450);
    } else {
      goto(cur+1);
    }
  }
  return { goto: goto, getCur: function(){ return cur; }, autoAdvance: autoAdvance };
}
wireAutoplay('trackHH6', buildCardStack('HH6', 'trackHH6'));
(function(){
  // Mirrors the real "X of 9 ready" progress text into a second element that
  // only renders in the mobile bottom-sheet layout (CSS-hidden elsewhere) -
  // keeps a single source of truth (progTxHH6) rather than duplicating the
  // ready-count logic.
  var src = document.getElementById('progTxHH6');
  var mirror = document.getElementById('labMirrorHH6');
  if (!src || !mirror) return;
  function sync(){ mirror.textContent = src.textContent; }
  sync();
  new MutationObserver(sync).observe(src, {characterData:true, childList:true, subtree:true});
})();
(function(){
  // Mobile (<=640px) "M9" layout wants the sidebar/summary to render AFTER
  // the deck, as a sheet. CSS `order` inside a display:contents grid was
  // tried first and measured the row height wrong (the summary's wrapped
  // text got painted over by the next section). A real DOM move has no
  // such ambiguity - physically relocate sidebarBase after .sliderBase for
  // mobile, and put it back inside colLeftHH6 (its original desktop/tablet
  // position, after the lede) whenever the viewport is wider. IDs are
  // untouched throughout so every existing lookup still works.
  var sidebarBase = document.querySelector('.sidebarBase');
  var colLeftHH6 = document.querySelector('.colLeftHH6');
  var sliderBase = document.querySelector('.sliderBase');
  var pagegrid = document.querySelector('.pagegridHH6');
  if (!sidebarBase || !colLeftHH6 || !sliderBase || !pagegrid) return;
  var mq = window.matchMedia('(max-width:640px)');
  function apply(e){
    if (e.matches) {
      if (sidebarBase.parentElement !== pagegrid) pagegrid.insertBefore(sidebarBase, sliderBase.nextSibling);
    } else {
      if (sidebarBase.parentElement !== colLeftHH6) colLeftHH6.appendChild(sidebarBase);
    }
  }
  apply(mq);
  mq.addEventListener('change', apply);
})();
(function(){
  // Section 5 mobile ("M2") wants the CTA last, after the tip cards, rather
  // than tucked under the lede. Same DOM-move approach as Section 3's sheet -
  // reversed automatically above 640px. The <a> keeps its href/classes.
  var head = document.querySelector('.sec5 .headW4');
  var wrap = document.querySelector('.sec5 .wrap');
  if (!head || !wrap) return;
  var cta = head.querySelector('.btn');
  if (!cta) return;
  var mq = window.matchMedia('(max-width:640px)');
  function apply(e){
    if (e.matches) { if (cta.parentElement !== wrap) wrap.appendChild(cta); }
    else { if (cta.parentElement !== head) head.appendChild(cta); }
  }
  apply(mq);
  mq.addEventListener('change', apply);
})();
</script>
<script>
(function(){
  var TESTIMONIALS = [
    {
      quote: "My uncle passed away and I needed a Greek visa within days. They got me an embassy appointment inside 24 hours.",
      who: "UK traveller", tag: "Greece visa · urgent appointment", date: "Nov 2026",
      flag: "https://flagcdn.com/w80/gr.png", rating: 5
    },
    {
      quote: "My Spain application moved fast and smoothly, no chasing needed. The visa came back right on schedule.",
      who: "UK traveller", tag: "Spain visa · smooth process", date: "Dec 2026",
      flag: "https://flagcdn.com/w80/es.png", rating: 5
    },
    {
      quote: "Applying for Luxembourg, I messaged on a weekend not expecting a reply. Someone answered within the hour and had my appointment sorted fast.",
      who: "UK traveller", tag: "Luxembourg visa · fast turnaround", date: "Nov 2026",
      flag: "https://flagcdn.com/w80/lu.png", rating: 5
    }
  ];

  var stack = document.getElementById('carStack');
  var dotsWrap = document.getElementById('carDots');
  var pauseLabel = document.getElementById('carPauseText');
  var n = TESTIMONIALS.length;
  var current = 0;
  var timer = null;
  var INTERVAL = 5000;

  function starSvg(){
    return '<i><svg viewBox="0 0 24 24"><path d="M12 2l3 6.5 7 .8-5 4.7 1.4 7L12 18l-6.4 3 1.4-7-5-4.7 7-.8z"/></svg></i>';
  }

  var SLOTS = ['front', 'right', 'left']; // front first, then the two it rotates through
  var WORD_CAP = 15; // below ALL 3 real lengths (17/21/23) so every quote is truncated, none left reading as "finished" vs "cut off"

  function truncateWords(text, cap){
    var words = text.trim().split(/\s+/);
    if (words.length <= cap) return text;
    return words.slice(0, cap).join(' ') + '…';
  }

  function cardHtml(t){
    var stars = '';
    for (var s = 0; s < (t.rating || 5); s++) stars += starSvg();
    var bq = '<blockquote>“' + truncateWords(t.quote, WORD_CAP) + '”</blockquote>';
    var frontMeta = '<div class="meta frontMeta"><img loading="lazy" decoding="async" src="' + t.flag + '" alt=""><span>' + t.who + ' · ' + t.tag + ' · ' + t.date + '</span></div>';
    var backMeta = '<div class="meta backMeta">' + t.who + ' · ' + t.date + '</div>';
    var tiles = '<span class="tm-tiles" role="img" aria-label="Rated ' + (t.rating||5) + ' out of 5">' + stars + '</span>';
    return tiles + bq + frontMeta + backMeta;
  }

  var cardEls = [];

  function buildCards(){
    stack.innerHTML = '';
    cardEls = TESTIMONIALS.map(function(t){
      var card = document.createElement('div');
      card.className = 'carCard';
      card.setAttribute('role', 'group');
      card.setAttribute('aria-roledescription', 'slide');
      card.innerHTML = cardHtml(t);
      stack.appendChild(card);
      return card;
    });
  }

  function render(){
    for (var t = 0; t < n; t++) {
      var offset = (t - current + n) % n;
      var slot = SLOTS[offset] || 'left';
      cardEls[t].setAttribute('data-slot', slot);
      cardEls[t].setAttribute('aria-hidden', slot === 'front' ? 'false' : 'true');
    }
    dotsWrap.querySelectorAll('button').forEach(function(d, i){
      d.classList.toggle('on', i === current);
      d.setAttribute('aria-selected', i === current ? 'true' : 'false');
    });
  }

  function buildDots(){
    dotsWrap.innerHTML = '';
    for (var i = 0; i < n; i++) {
      var b = document.createElement('button');
      b.type = 'button';
      b.setAttribute('role', 'tab');
      b.setAttribute('aria-label', 'Show testimonial ' + (i + 1) + ' of ' + n);
      b.addEventListener('click', function(idx){ return function(){ goTo(idx); restart(); }; }(i));
      dotsWrap.appendChild(b);
    }
  }

  function advance(){
    current = (current + 1) % n;
    render();
  }

  function goTo(i){
    current = i;
    render();
  }

  function start(){
    stop();
    timer = setInterval(advance, INTERVAL);
    pauseLabel.textContent = 'Auto-advances every 5s · hover to pause';
  }
  function stop(){
    if (timer) { clearInterval(timer); timer = null; }
  }
  function restart(){ start(); }

  stack.addEventListener('mouseenter', function(){ stop(); pauseLabel.textContent = 'Paused'; });
  stack.addEventListener('mouseleave', function(){ start(); });
  stack.addEventListener('focusin', function(){ stop(); pauseLabel.textContent = 'Paused'; });
  stack.addEventListener('focusout', function(){ start(); });
  stack.addEventListener('keydown', function(e){
    if (e.key === 'ArrowRight') { current = (current + 1) % n; render(); }
    if (e.key === 'ArrowLeft') { current = (current - 1 + n) % n; render(); }
  });

  buildCards();
  buildDots();
  render();
  start();
})();
</script>
<script src="https://widget.trustpilot.com/bootstrap/v5/tp.widget.bootstrap.min.js" async></script>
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
  initTrustBox(document.querySelector('.trustpilot-widget'));
})();
</script>
<script>
(function(){
  // Real phone-number validation (libphonenumber-js, max metadata build) — same vendored
  // script already live site-wide, loaded once async. Falls back to the plain digit-length
  // check below if it hasn't loaded yet, so validation never hard-breaks.
  if(!window.__pcLibLoading && !window.libphonenumber){
    window.__pcLibLoading=1;
    var s=document.createElement('script');
    s.src='https://beyondpassports.co.uk/assets/vendor/libphonenumber.js?v=1';
    s.async=true;
    document.head.appendChild(s);
  }
  var C=[
   ["United Kingdom","GB","+44",[10,10]],["Ireland","IE","+353",[7,9]],["France","FR","+33",[9,9]],
   ["Germany","DE","+49",[10,11]],["Spain","ES","+34",[9,9]],["Italy","IT","+39",[9,10]],
   ["Netherlands","NL","+31",[9,9]],["Belgium","BE","+32",[8,9]],["Portugal","PT","+351",[9,9]],
   ["Poland","PL","+48",[9,9]],["Greece","GR","+30",[10,10]],["Austria","AT","+43",[9,13]],
   ["Czechia","CZ","+420",[9,9]],["Switzerland","CH","+41",[9,9]],["Sweden","SE","+46",[7,9]],
   ["Denmark","DK","+45",[8,8]],["Norway","NO","+47",[8,8]],["United States","US","+1",[10,10]],
   ["Canada","CA","+1",[10,10]],["India","IN","+91",[10,10]],["Pakistan","PK","+92",[10,10]],
   ["Bangladesh","BD","+880",[10,10]],["Nigeria","NG","+234",[8,10]],["Kenya","KE","+254",[9,9]],
   ["South Africa","ZA","+27",[9,9]],["UAE","AE","+971",[9,9]],["Saudi Arabia","SA","+966",[9,9]],
   ["Qatar","QA","+974",[8,8]],["Australia","AU","+61",[9,9]],["New Zealand","NZ","+64",[8,10]],
   ["Turkey","TR","+90",[10,10]],["China","CN","+86",[11,11]],
   ["Estonia","EE","+372",[7,8]],["Finland","FI","+358",[9,10]],["Hungary","HU","+36",[9,9]],
   ["Iceland","IS","+354",[7,7]],["Latvia","LV","+371",[8,8]],["Liechtenstein","LI","+423",[7,9]],
   ["Lithuania","LT","+370",[8,8]],["Luxembourg","LU","+352",[9,9]],["Malta","MT","+356",[8,8]],
   ["Slovakia","SK","+421",[9,9]],["Slovenia","SI","+386",[8,8]],["Croatia","HR","+385",[8,9]],
   ["Morocco","MA","+212",[9,9]],["Algeria","DZ","+213",[9,9]],["Afghanistan","AF","+93",[9,9]],
   ["Nepal","NP","+977",[10,10]],["Somalia","SO","+252",[7,9]],["Equatorial Guinea","GQ","+240",[9,9]],
   ["Russia","RU","+7",[10,10]],["Cambodia","KH","+855",[8,9]],["Iran","IR","+98",[10,10]]
  ];
  function flimg(c){ return '<img class="pc-fl-img" src="https://beyondpassports.co.uk/assets/flags/'+c[1].toLowerCase()+'.svg" alt="" width="18" height="13">'; }
  function initOne(root){
    if(root.__pc) return; root.__pc=1;
    var btn=root.querySelector('[data-pc-toggle]'), pop=root.querySelector('[data-pc-pop]'),
        fl=root.querySelector('[data-pc-fl]'), dcEls=root.querySelectorAll('[data-pc-dc]'),
        dial=root.querySelector('[data-pc-dial]'), input=root.querySelector('.pc-input');
    var cur=C[0];
    pop.innerHTML='<input class="pc-search" placeholder="Search country or code" aria-label="Search country"><ul class="pc-list"></ul>';
    var search=pop.querySelector('.pc-search'), ul=pop.querySelector('.pc-list');
    function paint(c){ cur=c; fl.innerHTML=flimg(c); dcEls.forEach(function(e){e.textContent=c[2];}); if(dial)dial.value=c[2]; }
    function render(q){
      q=(q||'').toLowerCase().trim(); ul.innerHTML='';
      C.filter(function(c){return !q||c[0].toLowerCase().indexOf(q)>-1||c[2].indexOf(q)>-1;})
       .forEach(function(c){
        var li=document.createElement('li'); li.className='pc-opt'; li.setAttribute('role','option');
        li.innerHTML='<span class="pc-fl">'+flimg(c)+'</span><span class="pc-nm">'+c[0]+'</span><span class="pc-dc">'+c[2]+'</span>';
        li.addEventListener('mousedown',function(e){e.preventDefault(); paint(c); close(); input&&input.focus();});
        ul.appendChild(li);
      });
    }
    function open(){ render(''); pop.hidden=false; btn.setAttribute('aria-expanded','true'); setTimeout(function(){search.focus();},20); }
    function close(){ pop.hidden=true; btn.setAttribute('aria-expanded','false'); }
    btn.addEventListener('click',function(e){ e.stopPropagation(); pop.hidden?open():close(); });
    search.addEventListener('input',function(){ render(this.value); });
    document.addEventListener('click',function(e){ if(!root.contains(e.target)) close(); });
    paint(cur);
    var err=document.createElement('div'); err.className='pc-err'; err.hidden=true; err.setAttribute('role','alert');
    root.parentNode.insertBefore(err, root.nextSibling);
    function showErr(m){ err.textContent=m; err.hidden=false; root.classList.add('pc-invalid'); }
    function clearErr(){ err.hidden=true; root.classList.remove('pc-invalid'); }
    function looksFake(d){
      if(/(\d)\1{5,}/.test(d)) return true;
      if(/^(\d)\1+$/.test(d)) return true;
      var asc='0123456789', desc='9876543210';
      if(d.length>=6 && (asc.indexOf(d)>-1 || desc.indexOf(d)>-1)) return true;
      return false;
    }
    function status(){
      var raw=(input.value||'').trim();
      if(!raw) return 'ok';
      var digits=raw.replace(/[^\d]/g,'');
      if(digits.slice(0,2)==='44'&&digits.length>10) digits=digits.slice(2);
      digits=digits.replace(/^0+/,'');
      if(looksFake(digits)) return 'bad';
      if(window.libphonenumber){
        var full=raw.charAt(0)==='+' ? raw : cur[2]+' '+digits;
        if(!window.libphonenumber.isValidPhoneNumber(full, cur[1])) return 'bad';
        var parsed=window.libphonenumber.parsePhoneNumberFromString(full, cur[1]);
        if(parsed && parsed.getType && parsed.getType()==='FIXED_LINE') return 'bad';
        return 'ok';
      }
      if(cur[1]==='GB') return /^7\d{9}$/.test(digits) ? 'ok' : 'bad';
      var rng=cur[3]||[6,15];
      return (digits.length>=rng[0] && digits.length<=rng[1]) ? 'ok' : 'bad';
    }
    input.addEventListener('input', clearErr);
    input.addEventListener('blur', function(){ if(status()==='bad'){ showErr('Enter a valid '+cur[0]+' phone number.'); } });
    root.pcStatus = status;
    root.pcShowErr = showErr;
    root.pcCur = function(){ return cur; };
  }
  function initAll(){ document.querySelectorAll('[data-pc]').forEach(initOne); }
  if(document.readyState!=='loading') initAll(); else document.addEventListener('DOMContentLoaded',initAll);

  function wireHubForm(){
    var cta = document.getElementById('hubFormCta');
    var pc = document.querySelector('.pc-combo');
    var nat = document.getElementById('natSelect');
    var status = document.getElementById('statusSelect');
    var phone = document.getElementById('hubPhone');
    if(!cta || !pc) return;
    cta.addEventListener('click', function(ev){
      ev.preventDefault();
      if(!pc.pcStatus){ return; }
      var s = pc.pcStatus();
      if(s !== 'ok' || !phone.value.trim()){
        pc.pcShowErr(phone.value.trim() ? 'Enter a valid phone number.' : 'Enter your phone number.');
        phone.focus();
        return;
      }
      var cur = pc.pcCur();
      var phoneDigits = phone.value.trim().replace(/[^\d]/g,'');
      if(phoneDigits.slice(0,2)==='44' && phoneDigits.length>10) phoneDigits = phoneDigits.slice(2);
      phoneDigits = phoneDigits.replace(/^0+/,'');
      var fullPhone = cur[2] + ' ' + phoneDigits;
      var msg = 'Hi Beyond Passports, I need a Czechia appointment slot. Nationality: ' + nat.value + '. UK status: ' + status.value + '. My number: ' + fullPhone;
      var waUrl = 'https://wa.me/447882747584?text=' + encodeURIComponent(msg);

      var strip = document.getElementById('hubRedirectStrip');
      var fg = document.getElementById('hrsFg');
      var text = document.getElementById('hrsText');
      var link = document.getElementById('hrsLink');
      link.href = waUrl;
      document.querySelector('.formrow').style.display = 'none';
      strip.style.margin = '0 0 20px';
      strip.hidden = false;
      fg.classList.remove('go'); void fg.offsetWidth; fg.classList.add('go');
      var c = 3;
      text.textContent = 'Opening WhatsApp in ' + c + 's...';
      var w = false;
      var t = setInterval(function(){
        c--;
        if(c <= 0){
          clearInterval(t);
          if(!w){ w = true; window.open(waUrl, '_blank'); }
          text.textContent = 'Opened in a new tab.';
          return;
        }
        text.textContent = 'Opening WhatsApp in ' + c + 's...';
      }, 1000);
    });
  }
  if(document.readyState!=='loading') wireHubForm(); else document.addEventListener('DOMContentLoaded',wireHubForm);
})();

function initStickyCapsule(){
  // Sticky "B - Floating premium capsule": reappears while scrolling UP through the
  // sections below the hero's slot-availability bar. Hidden near the top (where the
  // full bar is already visible) and hidden while scrolling down.
  var wrap = document.getElementById('stickyCapsuleWrap');
  var anchor = document.getElementById('slotWave') && document.getElementById('slotWave').closest('.barwrap');
  if (!wrap || !anchor) return;
  var triggerY = 0;
  function recalc(){ triggerY = anchor.getBoundingClientRect().bottom + window.scrollY; }
  recalc();
  window.addEventListener('resize', recalc);
  var lastY = window.scrollY;
  window.addEventListener('scroll', function(){
    var y = window.scrollY;
    if (y < triggerY) {
      wrap.classList.remove('show');
    } else if (y < lastY - 2) {
      wrap.classList.add('show');
    } else if (y > lastY + 2) {
      wrap.classList.remove('show');
    }
    lastY = y;
  }, {passive:true});

  // keep the capsule's countdown text in sync with the hero's #resetTimer
  var heroTimer = document.getElementById('resetTimer');
  var capTimer = document.getElementById('stickyCtd');
  if (heroTimer && capTimer) {
    setInterval(function(){ capTimer.textContent = '⏱ ' + heroTimer.textContent; }, 1000);
  }
}
if(document.readyState!=='loading') initStickyCapsule(); else document.addEventListener('DOMContentLoaded',initStickyCapsule);

function initStatCarouselDots(){
  var strip = document.getElementById('heroStatstrip');
  var dots = document.getElementById('heroStatDots');
  if (!strip || !dots) return;
  var dotEls = Array.prototype.slice.call(dots.children);
  var n = dotEls.length;
  var cur = 0;
  var timer = null;
  var restartTimeout = null;

  function goTo(i){
    cur = ((i % n) + n) % n;
    strip.scrollTo({ left: cur * strip.clientWidth, behavior: 'smooth' });
  }
  function updateDotsFromScroll(){
    var idx = Math.round(strip.scrollLeft / strip.clientWidth);
    idx = Math.max(0, Math.min(n - 1, idx));
    cur = idx;
    dotEls.forEach(function(d, i){ d.classList.toggle('on', i === idx); });
  }
  function start(){ if (timer) return; timer = setInterval(function(){ goTo(cur + 1); }, 3500); }
  function stop(){ clearInterval(timer); timer = null; }
  function restartSoon(){ stop(); clearTimeout(restartTimeout); restartTimeout = setTimeout(start, 2000); }

  strip.addEventListener('scroll', updateDotsFromScroll, {passive:true});
  strip.addEventListener('pointerdown', stop);
  strip.addEventListener('pointerup', restartSoon);
  strip.addEventListener('touchstart', stop, {passive:true});
  strip.addEventListener('touchend', restartSoon, {passive:true});
  dotEls.forEach(function(d, i){ d.style.cursor = 'pointer'; d.addEventListener('click', function(){ stop(); goTo(i); restartSoon(); }); });

  start();
}
if(document.readyState!=='loading') initStatCarouselDots(); else document.addEventListener('DOMContentLoaded',initStatCarouselDots);
</script>

<script>
/* Section 10 mobile (<=640px) only: move the Trustpilot "review us" block out
   of the heading column and down to the end of the section, after the deck,
   its dots and the auto-advance note. CSS order can't do this because the
   block lives inside .tmSplit-head, a different subtree from .tmSplit-car.
   The widget markup itself is never touched - only where it sits. */
(function(){
  var tp = document.querySelector('.tmSplit-head .tprp-write-wrap') || document.querySelector('.tprp-write-wrap');
  var head = document.querySelector('.tmSplit-head');
  var wrap = document.querySelector('.tmSplit-car .carWrap');
  if (!tp || !head || !wrap) return;
  var mq = window.matchMedia('(max-width:640px)');
  function apply(e){
    if (e.matches) { if (tp.parentElement !== wrap) wrap.appendChild(tp); }
    else { if (tp.parentElement !== head) head.appendChild(tp); }
  }
  apply(mq);
  mq.addEventListener('change', apply);
})();
</script>

<script>
/* Section 8 mobile (<=640px) only: "M4 - price-first accordion". Toggles
   .m4open on a .tier to reveal its feature list, CTA and fine print. No markup
   is changed and nothing runs above 640px, so tablet and desktop are untouched. */
(function(){
  var mq = window.matchMedia('(max-width:640px)');
  var tiers = Array.prototype.slice.call(document.querySelectorAll('.pricesec .tier'));
  if (!tiers.length) return;
  function inBody(el, tier){
    while (el && el !== tier){
      if (el.tagName === 'UL' || (el.classList && (el.classList.contains('btn') || el.classList.contains('fine')))) return true;
      el = el.parentElement;
    }
    return false;
  }
  tiers.forEach(function(t){
    t.addEventListener('click', function(e){
      if (!mq.matches) return;
      if (inBody(e.target, t)) return;           /* let the CTA and body text behave normally */
      var open = t.classList.toggle('m4open');
      t.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    t.addEventListener('keydown', function(e){
      if (!mq.matches || e.target !== t) return;
      if (e.key !== 'Enter' && e.key !== ' ') return;
      e.preventDefault();
      var open = t.classList.toggle('m4open');
      t.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });
  function apply(e){
    tiers.forEach(function(t){
      if (e.matches){
        var open = t.classList.contains('feat');  /* "Most chosen" opens by default */
        t.setAttribute('tabindex','0');
        t.classList.toggle('m4open', open);
        t.setAttribute('aria-expanded', open ? 'true' : 'false');
      } else {
        t.removeAttribute('tabindex');
        t.removeAttribute('aria-expanded');
        t.classList.remove('m4open');
      }
    });
  }
  apply(mq);
  mq.addEventListener('change', apply);
})();
</script>

<div class="stickyCapsule-wrap" id="stickyCapsuleWrap">
  <div class="stickyCapsule-inner">
    <div class="stickyCapsule">
      <div class="ring" id="stickyRing"><span id="stickyCount">7</span></div>
      <span class="txt">Czechia slots open now<small>13h 57m until pool refreshes</small></span>
      <span class="ctd" id="stickyCtd">⏱ 13h 57m</span>
      <a class="btn" href="#hubFormCta" onclick="document.getElementById('hubPhone').focus();return true;">Check slots →</a>
    </div>
  </div>
</div>
<script>
/* ===== FAQPage structured data, generated from the FAQ accordion itself =====
   Built at runtime from .tr-faqpanel details so the schema can never drift
   from the visible answers, which is what Google requires. Add or remove a
   <details> in Section 7 and the markup updates with it. No hand-maintained
   copy of the Q&A text exists anywhere. */
/* ===== Open Graph, kept in step with the page's own metadata ==============
   The tags themselves are STATIC in <head> on purpose: Facebook, WhatsApp,
   LinkedIn and Slack crawlers do not execute JavaScript, so a JS-injected
   og:image is never seen and the link preview comes back empty. What runs
   here only re-derives og:title / og:description / og:url from <title>, the
   meta description and the canonical, so the three can never drift apart
   when one of them is edited. If the static values are already correct this
   changes nothing. */
(function(){
  function syncOpenGraph(){
    // OG uses property=, Twitter uses name=; attr says which.
    function set(attr, key, value){
      if (!value) return;
      var tag = document.querySelector('meta[' + attr + '="' + key + '"]');
      if (!tag) {
        tag = document.createElement('meta');
        tag.setAttribute(attr, key);
        document.head.appendChild(tag);
      }
      if (tag.getAttribute('content') !== value) tag.setAttribute('content', value);
    }
    var desc = document.querySelector('meta[name="description"]');
    var canonical = document.querySelector('link[rel="canonical"]');
    var descText = desc && desc.getAttribute('content');
    set('property', 'og:title', document.title);
    set('property', 'og:description', descText);
    set('property', 'og:url', canonical && canonical.getAttribute('href'));
    set('name', 'twitter:title', document.title);
    set('name', 'twitter:description', descText);
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', syncOpenGraph);
  } else {
    syncOpenGraph();
  }
  window.syncOpenGraph = syncOpenGraph;
})();

/* BreadcrumbList is emitted server-side by partials/breadcrumbs.blade.php now.
   It used to be rebuilt here from the rendered nav, which meant any crawler that
   does not run JavaScript saw no breadcrumb at all. */

(function(){
  // Schema.org keys start with an at-sign, and an at-sign followed by a word is
  // read as a directive by Blade, so the keys are built from a char code instead.
  var AT = String.fromCharCode(64);
  function buildFaqSchema(){
    var panel = document.querySelector('.tr-faqpanel');
    if (!panel) return;
    var items = [].slice.call(panel.querySelectorAll('details'));
    var existing = document.getElementById('faqSchema');
    if (!items.length) { if (existing) existing.remove(); return; }

    var qa = items.map(function(d){
      var summary = d.querySelector('summary');
      if (!summary) return null;
      var answer = [].slice.call(d.children)
        .filter(function(c){ return c.tagName !== 'SUMMARY'; })
        .map(function(c){ return c.textContent; })
        .join(' ')
        .replace(/\s+/g, ' ').trim();
      var question = summary.textContent.replace(/\s+/g, ' ').trim();
      if (!question || !answer) return null;
      var qEntry = {};
      qEntry[AT + 'type'] = 'Question';
      qEntry.name = question;
      qEntry.acceptedAnswer = {};
      qEntry.acceptedAnswer[AT + 'type'] = 'Answer';
      qEntry.acceptedAnswer.text = answer;
      return qEntry;
    }).filter(Boolean);

    if (!qa.length) { if (existing) existing.remove(); return; }

    var json = JSON.stringify({
      [AT + 'context']: 'https://schema.org',
      [AT + 'type']: 'FAQPage',
      mainEntity: qa
    });
    // Escape "<" so a closing script tag inside an answer can never end this
    // block early. (Writing that tag literally here would do exactly that.)
    json = json.replace(/</g, '\\u003c');

    var el = existing || document.createElement('script');
    el.type = 'application/ld+json';
    el.id = 'faqSchema';
    el.textContent = json;
    if (!existing) document.head.appendChild(el);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', buildFaqSchema);
  } else {
    buildFaqSchema();
  }
  // Exposed so anything that swaps the FAQ list can refresh the schema.
  window.buildFaqSchema = buildFaqSchema;
})();
</script>
@endsection
