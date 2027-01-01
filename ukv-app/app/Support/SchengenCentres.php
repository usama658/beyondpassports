<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Single source of truth for Schengen application-centre facts.
 *
 * Two kinds of data live here, and they used to live in two places that drifted apart:
 *
 *  - OPERATORS: who runs the UK visa application centres for each destination, the live
 *    booking URL, and a short ops note. Previously a private const inside
 *    SchengenPortalSeeder, so nothing outside the seeder could read it.
 *  - CENTRES: the per-centre detail a visitor actually needs. Real street address, opening
 *    hours, Google rating, and which UK regions that centre is allowed to serve. This was
 *    hardcoded separately into each appointment hub Blade view, which is why the database
 *    ended up holding city-centre placeholders (address null, postcode WC2N 5DU) while the
 *    pages held the real thing.
 *
 * Both seeders and the appointment hub pages now read from here, so a correction lands in
 * one place instead of four. CENTRES is only populated for countries with a hub page built;
 * every other country falls back to the city list in SchengenCentreSeeder.
 *
 * Ratings are Google review scores captured when the page was built. They drift, so treat
 * them as a snapshot and re-pull rather than assuming they are current.
 */
final class SchengenCentres
{
    /** @var array<string, array{0:string,1:string,2:string}> slug => [operator, bookingUrl, note] */
    public const OPERATORS = [
// The Embassy also takes ordinary short-stay applications direct, which most do not,
        // but by email request only, few slots, weeks ahead, and it refers people to VFS for
        // speed. Insurance has two extras beyond the usual EUR30k: winter sport cover for any
        // trip between November and April, and Covid cover, both verbatim from BMEIA London.
        'austria'       => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/aut', 'London/Manchester/Edinburgh, free choice, decided in London. GBP28.80 VFS fee. Embassy (18 Belgrave Mews West) takes direct applications by email but is slower. Insurance needs winter sport (Nov-Apr) and Covid cover.'],
// Was "London + Edinburgh", which was wrong: all THREE TLS centres take Belgium, free
        // choice, confirmed 2026-12-28. Two-step flow, Visa On Web first then TLScontact.
        // Decide/refuse is split: the Embassy may approve, only IBZ Brussels may refuse, the
        // same shape Norway has with UDI Oslo.
        'belgium'       => ['TLScontact', 'https://visas-be.tlscontact.com/visa/gb', 'London/Manchester/Edinburgh, free choice. Visa On Web form first, then TLS calendar. GBP34.70 TLS fee, non-refundable. Embassy may approve but only IBZ Brussels may refuse. Insurance needs ZERO excess.'],
// "Long-stay D lodged at embassy" stopped being true on 1 January 2027: the Consular
        // Section no longer takes visa applications on site at all, Type D included, and
        // everything goes to VFS except family of Bulgarian and EU nationals. Confirmed on
        // the consulate's own London site. The family exception is split London/Edinburgh by
        // the applicant's UK address, which is a first for this series.
        'bulgaria'      => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/bgr', 'London/Manchester/Edinburgh, free choice. GBP29.70 VFS fee. From Jan 2027 the embassy takes NOTHING but family of BG/EU nationals, Type D included; that exception splits London/Edinburgh by address. Appeal window only 14 days.'],
// The "~15th monthly" note was right and is now sourced: the Embassy's own page says
        // the following month's slots typically open around the 15th, which makes it one of
        // very few release patterns here that is published rather than inferred from Reddit.
        // CroVisa form first, then VFS. Service fee genuinely differs by centre.
        'croatia'       => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/hrv', 'London/Manchester/Edinburgh, free choice, decided in London. CroVisa form first. Next month slots open ~15th (Embassy-published). Fee EUR33 London, EUR36 Manchester/Edinburgh. Embassy = EU/Croatian family only, fee waived.'],
// WAS WRONG and it mattered: this said "London/Manchester/Edinburgh", and with no
        // PER_COUNTRY entry the seeder fell through to the default three cities, so we held
        // bookable nodes for two centres that do not accept Czech applications at all.
        // Adding the CENTRES block above retires both through the stand-down path.
        'czechia'       => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/cze', 'LONDON ONLY, the sole UK centre, verified against VFS own list. No Manchester, no Edinburgh. Service fee EUR26.20. Embassy = exempt categories only, fee waived. Manchester consulate takes no visa work.'],
                // "45-80d" was a vague note with no sourcing. Resolved 2026-12-27 into its three
        // real layers: the legal cap is the ordinary 15/45 under Art. 23, the Embassy has
        // itself published up to 40 days for files received after 27 Aug 2025, and 45 to 80
        // is what applicants report. A backlog on top of the normal law, not a Danish regime.
        'denmark'       => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/dnk', 'Two portals: ApplyVisa for the form and EUR90 fee, VFS for biometrics. Embassy admits up to 40d; applicants report longer.'],
// Five centres, the first country here with that many: London, Birmingham, Manchester,
        // Edinburgh and Cardiff, no catchment on any of them. Two things genuinely Estonia's
        // own: a pre-form (Eelviisataotlus) on the Ministry's own portal before VFS will book,
        // and the tightest appeal deadline built so far, 10 days, shortened from 30 on 18 Jul
        // 2025. The Embassy in London decides; PBGB/KAPO consultation is the escalation path.
        'estonia'       => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/est', 'Eelviisataotlus pre-form required before VFS booking. London/Birmingham/Manchester/Edinburgh/Cardiff, no catchment. Embassy decides; PBGB/KAPO referral extends to 45d. Appeal: 10 days to MFA Tallinn.'],
// Pre-form on finlandvisa.fi first, no fee taken there, just a reference VFS later
        // asks for. London decides every file; EU-family route excludes family of a Finnish
        // citizen unless that citizen exercised free movement elsewhere first (Surinder
        // Singh, same carve-out as Germany). Appeal: 30 days to MFA Helsinki, EUR255, no
        // English route, both fees refunded on a successful review/appeal.
        'finland'       => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/fin/', 'finlandvisa.fi pre-form required (no fee) before VFS booking. London/Manchester/Edinburgh, no catchment. Appeal: 30 days to MFA Helsinki, EUR255, Finnish/Swedish only.'],
        'france'        => ['TLScontact', 'https://visas-fr.tlscontact.com/visa/gb', 'Apply france-visas.gouv.fr first. London = Wandsworth.'],
        'germany'       => ['TLScontact', 'https://visas-de.tlscontact.com/en-us', 'NOT VFS. Waiting list from 01.06.2026.'],
        // Corrected 2026-12-26: no published postcode list exists. GVCW states only a soft
        // "apply based on your residence address" guideline, closer to France's free-choice
        // model than Spain's strict regional one. The old "centre by postcode" note was wrong.
        'greece'        => ['Global Visa Center World (GVCW)', 'https://uk-gr.gvcworld.eu/en', 'NOT VFS/TLS. Soft residence guideline, no postcode lock, free choice in practice.'],
        'hungary'       => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/hun', 'Centre allocated by UK postcode.'],
        // Pre-registration only, and the distinction matters: visa.government.is issues a
        // reference and a printout, it takes no fee and no uploads. Not a Denmark-style gate
        // where the calendar stays locked until a government fee clears. EUR40 is the VFS
        // service fee, the highest of any country built here.
        'iceland'       => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/isl', 'Pre-register visa.government.is (no fee, not a gate), then VFS for fees and biometrics. London embassy decides; Cardiff centre added Apr 2026.'],
        // Three centres, not two: London (relocated 23 Jun 2025 to a dedicated Italy-only
        // office at 8-20 Pocock St, NOT the shared 66 Wilson Street hub Portugal uses),
        // Manchester and Edinburgh. All three only collect; every file is couriered to the
        // Consulate General in London, which is the sole deciding post.
        'italy'         => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/ita', 'London/Manchester/Edinburgh. London decides all 3; MAN/EDI couriered, +2-3 days.'],
        'latvia'        => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/lva/', 'London/Manchester/Edinburgh.'],
        // Was che/en/gbr, which is VFS's mirror portal for people IN Switzerland applying to
        // the UK, not UK residents applying to Switzerland. Fixed 2026-12-27 to gbr/en/che,
        // the same URL Switzerland itself carries, which is correct: there is no separate
        // Liechtenstein booking at all. You book Switzerland and name Liechtenstein as the
        // destination on the form.
        'liechtenstein' => ['VFS Global (via Switzerland)', 'https://visa.vfsglobal.com/gbr/en/che', 'Represented by Switzerland: no separate centre, booking or sticker. Book Switzerland, name Liechtenstein on the form. Only long-stay goes to Vaduz.'],
        'lithuania'     => ['VFS Global', 'https://www.vfsglobal.com/lithuania/uk/', 'London/Manchester/Edinburgh/Cardiff.'],
        'luxembourg'    => ['Embassy direct', 'https://londres.mae.lu/en/service_citoyens/visa-immigration.html', 'No VFS/TLS and no portal at all. Book by emailing londres.consulat@mae.etat.lu; an officer replies with a date. Paper form, fee at the counter, no service fee. London only; Edinburgh honorary consulate does no visa work.'],
        'malta'         => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/mlt/book-an-appointment', 'Book directly.'],
        'netherlands'   => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/nld/book-an-appointment', 'London/Manchester/Edinburgh/Birmingham.'],
// TWO centres, London and Edinburgh. Manchester does not take Norway, so this must
        // not be left to DEFAULT_CITIES. The UDI step is heavier than Iceland's equivalent:
        // it collects the whole EUR90 government fee and issues a DUF case number before VFS
        // sees anything. Not a review of the file, so never describe it as pre-approval.
        'norway'        => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/nor/book-an-appointment', 'London + Edinburgh only, NOT Manchester. UDI portal takes the EUR90 fee and issues a DUF number first; VFS charges EUR27. Embassy may approve, only UDI Oslo may refuse.'],
        'poland'        => ['Embassy direct (e-Konsulat)', 'https://secure.e-konsulat.gov.pl/', 'NOT VFS, no operator and no service fee. One UK consulate, London only. Tourist slots drop Sundays 11:00; other categories go to a lottery.'],
        // Tuesday, not Thursday. This note said Thu for a long time; our own daily
        // monitoring puts the great majority of releases on Tuesday morning, which is
        // what the Portugal hub page tells visitors. Owner confirmed Tuesday 2026-12-25.
        'portugal'      => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/prt/', 'Slots released weekly (Tue am).'],
        // Two processing consulates, London and Manchester, assigned by UK address, not chosen.
        // eviza.mae.ro is the foreign-national portal; econsulat.ro is the Romanian-citizen
        // one and is linked from the same consulate homepages, which is a live confusion risk.
        'romania'       => ['Embassy direct (eViza)', 'https://eviza.mae.ro/', 'NOT VFS. eviza.mae.ro (NOT econsulat.ro): upload documents, an officer validates, then a calendar unlocks. London + Manchester only, assigned by address; Scotland goes to London. No service fee. Manchester is cash only.'],
// CORRECTED 2026-12-27. This said "Embassy direct, NOT outsourced", which was wrong.
        // Slovakia's foreign ministry (London embassy, Schengen visa page) says short-stay
        // applications go through a VFS Global OR BLS International centre in London or
        // Edinburgh, booked directly with the centre. Embassy-direct remains only for Type D
        // and a narrow exempt list. eZOV is still required, but it is a form generator that
        // prints a barcoded PDF: no uploads, no screening, no booking, no payment.
        'slovakia'      => ['VFS Global and BLS International', 'https://ezov.mzv.sk', 'DUAL OPERATOR, the only one. VFS and BLS both run London + Edinburgh, separate calendars and quotas. eZOV form generator first (print and sign, no uploads). London embassy decides all files.'],
// "or embassy direct" was misleading and is gone. The embassy route is the Visa Code
        // carve-out every outsourcing state must keep open, for EU/EEA/Swiss family, Type D,
        // diplomats and emergencies. Routine applicants are redirected to VFS.
        'slovenia'      => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/svn', 'London/Manchester/Edinburgh, free choice, all decided in London. GBP18.25 VFS fee. Embassy (17 Dartmouth St) is the exempt-category carve-out only, NOT an alternative queue.'],
        'spain'         => ['BLS International', 'https://uk.blsspainvisa.com/london/', 'Sole partner since Oct 2023. London/Manchester/Edinburgh. Strict jurisdiction, no cross-centre lodging.'],
        'sweden'        => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/swe/', 'London + Edinburgh. EUR20 VFS fee.'],
        // Switzerland moved TLScontact -> VFS in Jul 2025 (the docblock above already said
        // so; this row had not been updated to match). Confirmed VFS and sweepable on
        // 2026-10-03. Liechtenstein is represented by Switzerland and shares this VAC.
// Its OWN 2004 bilateral agreement, not the 1999 treaty Iceland and Norway share, and
        // the difference is not academic: the appeal goes to SEM in Bern and must be filed in
        // German, French or Italian. English is not accepted, which is true of neither of the
        // other two. Never treat "non-EU Schengen" as one legal structure.
        'switzerland'   => ['VFS Global', 'https://visa.vfsglobal.com/gbr/en/che', 'London/Manchester/Edinburgh, shared VAC with Liechtenstein. GBP20 VFS fee. Own 2004 treaty: appeal to SEM in DE/FR/IT only, CHF200 advance.'],
    ];

    /**
     * Per-centre detail for destinations with an appointment hub page.
     *
     * Ratings are strings, not floats, so the exact figure shown survives: 3.0 as a float
     * echoes as "3" and 2.29 rounds under number_format(.., 1). The displayed score has to
     * match the source it was taken from.
     *
     * @var array<string, list<array{city:string,address:string,postcode:?string,hours:string,rating:?string,reviews:?int,coversLabel:string,covers:string,note:?string,flag:?string,node?:bool}>>
     */
    //
    // ADDRESS IS THE ONE FIELD RENDERED ESCAPED. partials/appointment-centres.blade.php
    // prints hours, covers, coversLabel and note with {!! !!} but address with {{ }}, so an
    // HTML entity in an address double-encodes and the visitor reads "26&ndash;30" as text.
    // Use the literal character in addresses. Entities are fine in every other field.
    public const CENTRES = [
        // SHARED BUILDINGS. Most UK centres host several countries at once, so the same
        // Google listing appears under more than one slug below. Re-pull one and you must
        // re-pull the rest of its row, or two copies of one rating quietly diverge.
        //
        //   66 Wilson Street, London EC2A 2BT      3.6 (4,706)   portugal, netherlands, greece, denmark, iceland, norway, switzerland, slovakia (VFS), slovenia, austria, bulgaria, croatia, czechia, finland
        //   50 Devonshire Street North, Manchester 3.5 (2,439)   portugal, italy, netherlands, greece, denmark, iceland, switzerland, slovenia, austria, bulgaria, croatia, finland
        //   1 Rennie's Isle, Leith, Edinburgh      3.3 (1,351)   portugal, italy, netherlands, greece, denmark, iceland, norway, switzerland, slovakia (VFS), slovenia, austria, bulgaria, croatia, finland
        //   18 Ryeland Boulevard, Wandsworth       3.9 (3,748)   france, germany, belgium
        //   1 Portland Street, Manchester          3.8 (2,485)   france, germany, belgium
        //   Argyle House, Edinburgh EH3 9DS        4.1 (1,026)   france, germany, belgium
        //   2nd Floor, 5-14 South Road, Smethwick B67 7BN  3.6 (2,136)   netherlands, estonia
        //   19 Newport Road, Cardiff CF24 0AA      3.8 (282)     iceland, estonia
        //   20 St Andrew Street, London EC4A 3AG   2.7 (1,894)   spain, slovakia (BLS)
        //   6 Dock Place, Suite 1A, Edinburgh      3.2 (265)     spain, slovakia (BLS)
        //
        // Cardiff shipped with no rating at first and that was the wrong call. 3.8 (282) was
        // confirmed on the Google listing for 19 Newport Road on 2026-12-27. What held it up
        // was that the listing predates the Iceland desk, which opened on 1 April 2026: it
        // has been the VFS India centre at Oddfellows House for years, so most of those 282
        // reviews are Indian visa applicants. That is not a reason to withhold it. Every
        // other rating on this register is a shared listing too, 66 Wilson Street's 4,706
        // reviews being a mix of five countries' applicants. The test these figures have to
        // pass is whether the rating describes the building the applicant attends, not who
        // happened to write the reviews. Birdeye tracks the same profile at 268 rather than
        // 282, which is ordinary drift between aggregators, not a second figure.
        //
// Smethwick joins the register with Estonia's build: the Iceland build plan's build plan
        // for Estonia independently re-pulled this listing at 3.6 (2,140), four reviews above the
        // figure Netherlands already carries here. Ordinary drift, not a second figure, so the
        // existing verified 2,136 is what Estonia's card uses too; the two must be re-pulled
        // together from now on.
        //
        // Cardiff takes LITHUANIA, ICELAND and ESTONIA, and nothing else. The Iceland build
        // plan claimed it also handles Italy, Belgium, Denmark, Finland and Hungary, which
        // would have meant the shipped Italy and Denmark pages were each missing a centre.
        // Checked 2026-12-27: Italy and Denmark are explicitly NOT available at Cardiff, and
        // the only corroboration is our own Lithuania operator note, which has said Cardiff
        // all along. Do not add Cardiff to Italy or Denmark on the strength of that plan.
        // The building genuinely is multi-country, but the other tenant is the VFS India
        // centre, not other Schengen missions, which is what made the claim plausible.
        //
        // Sharing a building never implies sharing anything else. Operator, jurisdiction,
        // hours, fees and mechanic differ per country even at the same address: France has
        // no consular area while Germany locks Scotland to Edinburgh, both out of Wandsworth.
        // VFS Global, using the shared joint centres: 66 Wilson Street in London, Ardwick in
        // Manchester, Leith in Edinburgh. All three are the same buildings Italy and the
        // Netherlands use, which is why the ratings here match theirs.
        //
        // All three figures were wrong until 2026-12-25 and every one failed the same way:
        // the address field and the rating named different places. London carried the
        // Consulate General's score, Manchester carried something matching neither the centre
        // nor the consulate, and Edinburgh had no score because its address was the literal
        // string "Edinburgh, UK". If an address here is not a real street address, assume
        // whatever sits beside it is unverified too.
        //
        // Edinburgh really does route via Manchester, not London, and the ~2 day figure is
        // right. Portugal is the exception among the four: it splits the UK between TWO
        // deciding consulates, London and Manchester, and Edinburgh sits under Manchester's
        // (Scotland, Northern Ireland, the North, much of the Midlands). Italy and the
        // Netherlands centralise on a single post, so the instinct to "correct" Portugal to
        // London is wrong and was checked and rejected on 2026-12-25.
        'portugal' => [
            // 3.6 is the VFS centre at 66 Wilson Street, which is the address shown and the
            // place an applicant actually attends. The 3.1 (2,848) this used to carry belongs
            // to the Consulate General at 3 Portland Place, a different building doing a
            // different job: passports, citizen cards and civil registry for Portuguese
            // nationals, not Schengen visa submission. Rating and address have to name the
            // same place. (The Embassy at 11 Belgrave Square is a third listing, 1.8 (312),
            // and is not where anyone applies either.)
            ['city' => 'London', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;1pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => '5 regions', 'covers' => 'Greater London, East/South East/South West England, Channel Islands',
                'note' => '✓ Also hosts Wednesday morning walk-in sessions (new since Nov 2026)', 'flag' => null],
            // Shared VFS joint centre in Ardwick, the same building Italy and the Netherlands
            // use. The old 2.29 (2,164) matched neither real facility: not this centre, and
            // not the Portuguese Consulate-General at 1 Portland Street (3.6, 721). It was
            // almost certainly scraped against the "Manchester, UK" placeholder that sat in
            // the address field. Submission runs to noon even though the building closes later.
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => 'M12 6JH',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;12pm', 'rating' => '3.5', 'reviews' => 2439,
                'coversLabel' => '7 regions', 'covers' => 'Midlands, North East/West England, Yorkshire, Wales, Scotland, Northern Ireland',
                'note' => '✓ Main hub for northern/Welsh/NI jurisdictions', 'flag' => null],
            // Same shared VFS hub in Leith that Italy and the Netherlands use, not the
            // separate Indian visa centre on Ponton Street. It had no score because the
            // address was a "Edinburgh, UK" placeholder with nothing to match against.
            ['city' => 'Edinburgh', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;12pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Shared jurisdiction', 'covers' => 'Same Scotland/NI jurisdiction as Manchester',
                'note' => '⚠ Files route via Manchester, not London, adding ~2 days to processing', 'flag' => 'gotcha'],
        ],

        // Buildings shared with Germany, see the register at the top of CENTRES.
        // TLScontact. France sets no consular area inside the UK, so all three are open to
        // everyone and none is flagged. What differs is the Saturday add-on and Edinburgh's
        // shorter payment window after the allocation email.
        'france' => [
            // 3.9/3,748 corroborated independently across multiple aggregators (Chamber of
            // Commerce UK's breakdown sums to exactly 3,748, individual reviews attributed
            // "on Google"). A rival 3.5/8,521 figure turned up nowhere independently and
            // doesn't survive the same check Portugal's Manchester rating needed: pick the
            // corroborated number, don't trust the confident-sounding unsourced one.
            ['city' => 'London', 'address' => '18 Ryeland Boulevard, Ram Quarter, Wandsworth, London SW18 1UN', 'postcode' => 'SW18 1UN',
                'hours' => 'Mon&ndash;Fri 7:30am&ndash;3:30pm', 'rating' => '3.9', 'reviews' => 3748,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No assigned region, pick whichever centre suits you',
                'note' => '✓ Saturdays 9:30am&ndash;1:30pm, but only on TLScontact\'s paid £60 Prime Time add-on', 'flag' => null],
            ['city' => 'Manchester', 'address' => '1 Portland Street, Manchester M1 3BE', 'postcode' => 'M1 3BE',
                'hours' => 'Mon&ndash;Fri 7:30am&ndash;4pm', 'rating' => '3.8', 'reviews' => 2485,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No assigned region, pick whichever centre suits you',
                'note' => '✓ Saturdays 8:30am&ndash;3pm, also on the paid £60 Prime Time add-on', 'flag' => null],
            // Postcode corrected: Argyle House is EH3 9DS, not EH3 9DR, confirmed independently
            // across multiple commercial-property listings for the building itself.
            ['city' => 'Edinburgh', 'address' => 'Argyle House, 3 Lady Lawson Street, Edinburgh EH3 9DS', 'postcode' => 'EH3 9DS',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '4.1', 'reviews' => 1026,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No assigned region, pick whichever centre suits you',
                'note' => '✓ Shorter payment window here: 6 hours to confirm, not 12', 'flag' => null],
        ],

        // VFS Global again, but not Portugal's setup. Two things are Italy's alone. London is
        // a dedicated Italy-only centre (relocated 23 Jun 2025), which is why its rating sits
        // so far above the other two: Manchester and Edinburgh are shared multi-country hubs
        // whose scores reflect every embassy in the building, not Italy's own service. And
        // only London decides: the other two collect and courier, costing 2 to 3 days.
        'italy' => [
            // Literal en dash, not an entity: addresses are printed escaped (they are data,
            // not markup), so an &ndash; here would render as the eight characters it is.
            ['city' => 'London', 'address' => 'Ground Floor, 8–20 Pocock Street, London SE1 0BW', 'postcode' => 'SE1 0BW',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;5:30pm', 'rating' => '4.5', 'reviews' => 212,
                'coversLabel' => 'London district, and the only deciding post',
                'covers' => 'Decides every UK application, including those lodged in Manchester and Edinburgh',
                'note' => '✓ Dedicated Italy-only centre since June 2025, not the shared VFS hub. Passport collection 4pm to 5:30pm', 'flag' => null],
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => 'M12 6JH',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;3:30pm', 'rating' => '3.5', 'reviews' => 2439,
                'coversLabel' => 'Manchester district', 'covers' => 'Collects only. Your file is couriered to London, which decides it',
                'note' => '⚠ Add 2 to 3 working days for the courier leg to London. Collection 2pm to 4pm', 'flag' => null],
            ['city' => 'Edinburgh', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;3:30pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Edinburgh district', 'covers' => 'Collects only. Your file is couriered to London, which decides it',
                'note' => '⚠ Add 2 to 3 working days for the courier leg to London. Collection 2pm to 4pm', 'flag' => null],
        ],

        // VFS Global, and the only four-centre country here: it adds Birmingham. Two things
        // separate it from the rest. There is no catchment at all, so any UK resident may use
        // whichever centre suits them, and unlike Spain that choice is worth making, because
        // the three outside London add courier transit. Ratings are the shared buildings'
        // again, matching Portugal's London and Italy's Manchester and Edinburgh.
        'netherlands' => [
            ['city' => 'London', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, pick whichever of the four suits you',
                'note' => '✓ The fastest of the four: no courier leg, and collection runs 4pm to 5:30pm', 'flag' => null],
            ['city' => 'Birmingham', 'address' => '2nd Floor, 5–14 South Road, Smethwick B67 7BN', 'postcode' => 'B67 7BN',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2:30pm', 'rating' => '3.6', 'reviews' => 2136,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, pick whichever of the four suits you',
                'note' => '✓ Moved here from Augusta Street in July 2026, so older guides list the wrong address', 'flag' => null],
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => 'M12 6JH',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2:30pm', 'rating' => '3.5', 'reviews' => 2439,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, pick whichever of the four suits you',
                'note' => '✓ Reportedly less competition for slots here than London. Collection 3pm to 4:30pm', 'flag' => null],
            // 2pm, not 2:30. The building's general visa intake sometimes runs to 14:30, but
            // VFS's Dutch desk in Leith lists 08:30 to 14:00, and that is the counter this
            // applicant is attending. Quoting the later time would send someone at 14:15 to a
            // closed desk. Birmingham and Manchester really are 14:30; London is 16:00.
            ['city' => 'Edinburgh', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, pick whichever of the four suits you',
                'note' => '✓ Quietest of the four for slots. Collection 3pm to 4:30pm', 'flag' => null],
        ],

        // VFS Global, and the second four-centre country. Three of the four are the same
        // shared buildings the Netherlands uses, so those ratings come from the register
        // above; the fourth is Cardiff, which no other hub page here lists yet.
        //
        // Iceland is the first non-EU country built. The EU Visa Code still applies in full,
        // but through a 1999 Schengen Association Agreement rather than membership, and the
        // practical consequence is on the appeal route: a refusal goes to Iceland's own
        // Immigration and Asylum Appeals Board and stops there, with no path to the CJEU.
        //
        // Worth knowing but deliberately not on the page as a worry: Iceland runs very few
        // embassies, so in roughly 120 countries another Schengen state decides on its
        // behalf. The UK is not one of those cases. London has an Iceland embassy and decides
        // UK files locally, which is also why the passport never leaves the country.
        'iceland' => [
            ['city' => 'London', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the four will take your file',
                'note' => '✓ The only one with no courier leg: the Embassy that decides your file is in the same city', 'flag' => null],
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => 'M12 6JH',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2:30pm', 'rating' => '3.5', 'reviews' => 2439,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the four will take your file',
                'note' => '✓ Shared VFS hub. Your file is couriered to London to be decided, adding 2 to 5 working days', 'flag' => null],
            ['city' => 'Edinburgh', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the four will take your file',
                'note' => '✓ Convenient but not compulsory for Scotland. Couriered to London, adding 2 to 5 working days', 'flag' => null],
            // Newest of the four and a shared multi-country hub, not an Iceland-only office:
            // the Google listing is the long-standing VFS India centre at the same address,
            // which is why the review count is high for a desk this new. See the register.
            ['city' => 'Cardiff', 'address' => '19 Newport Road, Cardiff CF24 0AA', 'postcode' => 'CF24 0AA',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '3.8', 'reviews' => 282,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the four will take your file',
                'note' => '✓ Opened 1 April 2026, so guides written before then send Welsh applicants to London', 'flag' => null],
        ],

        // VFS Global, and the first country here with only TWO bookable centres. Manchester
        // does not take Norway applications, so the three-centre instinct that fits most VFS
        // countries is wrong and would send Mancunian applicants to a counter that will not
        // serve them. Both bookable buildings are shared hubs, so the ratings come from the
        // register above.
        //
        // Manchester is still listed, as a display-only warning card. Three rows therefore
        // render but only two are bookable, and because the grid modifier keys off row count
        // Norway lands on the plain repeat(3) layout rather than the centregridN3--two added
        // alongside this build. That modifier is still correct and still needed by the next
        // genuinely two-card country; Norway simply stopped being one.
        //
        // Norway and Iceland are parties to the SAME 1999 Schengen Association Agreement, not
        // two separate treaties, so the legal shape matches: Visa Code in full, a two-tier
        // domestic appeal, no route to the CJEU. Norway's second tier is the Immigration
        // Appeals Board (UNE), reached only after the issuing authority reconsiders.
        //
        // Where it genuinely diverges from Iceland is the money. Iceland's portal takes no
        // fee; Norway's UDI portal takes the whole EUR90 government fee upfront and issues a
        // DUF case number before VFS is involved at all. It still is not a review of the
        // file, so it must not be written up as any kind of pre-approval.
        //
        // The other thing worth getting right is who may refuse. London can approve a clean
        // file on its own authority but cannot refuse one: only UDI in Oslo can issue a
        // first-instance refusal, which is the actual mechanism behind the 15-to-45-day
        // extension rather than a generic "complex cases take longer".
        'norway' => [
            ['city' => 'London', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, either centre will take your file',
                'note' => '✓ No courier leg, and the Embassy that can approve your file is in the same city', 'flag' => null],
            // Display-only warning card, the same device Poland uses for the places applicants
            // wrongly turn up at. The building is real and busy, it is the shared VFS hub at
            // 50 Devonshire Street North that five other countries here use, which is exactly
            // why a Norway applicant in Manchester assumes it serves them. It does not.
            //
            // node => false keeps it out of SchengenCentreSeeder, so no bookable SupplyNode is
            // created for it. Rating is deliberately null even though this building has a
            // verified 3.5 (2,439) in the register above: a star score on a card that says you
            // will be turned away reads as a recommendation. Poland's two cards do the same.
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => null,
                'hours' => 'No Norway counter', 'rating' => null, 'reviews' => null,
                'coversLabel' => 'Not for Norway', 'covers' => 'A real VFS centre, but it handles other countries only. Norway is not one of them',
                'note' => '⚠ Do not book or turn up here for Norway. The nearest centres that will take your file are London and Edinburgh',
                'flag' => 'gotcha', 'node' => false],
            ['city' => 'Edinburgh', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, either centre will take your file',
                'note' => '✓ Convenient but not compulsory for Scotland. Couriered to London, adding 2 to 5 working days', 'flag' => null],
        ],

        // VFS Global since 1 July 2025, when it took over from TLScontact. Legacy TLScontact
        // pages for Switzerland still rank in search, so anything from static.tlscontact.com
        // is stale for this country; TLS does still run France, Germany and Italy here.
        //
        // Same three shared buildings as Portugal, so the ratings come from the register.
        //
        // The third non-EU country built, and the one that proves "non-EU Schengen" is a
        // category rather than a shared legal structure. Iceland and Norway are parties to one
        // 1999 treaty between them; Switzerland has its own 2004 bilateral agreement, in force
        // from 1 March 2008. Downstream of that: the appeal is a written objection to the
        // State Secretariat for Migration in Bern and then the Federal Administrative Court in
        // St. Gallen, it must be filed in German, French or Italian, and a CHF 200 procedural
        // advance applies. English is accepted by neither.
        //
        // Liechtenstein lives here and nowhere else. No separate centre, queue or sticker: you
        // book Switzerland, name Liechtenstein as the main destination, and London issues a
        // Swiss CHE visa covering both. Its nights also count towards Switzerland's total when
        // the main-destination rule is assessed. Only long-stay goes to Vaduz.
        //
        // The financial bar is the real gate, not the slot: CHF 100 per day of stay, CHF 30
        // for verified students. Where a Swiss host covers an applicant who cannot meet it,
        // the Verpflichtungserklaerung is issued by the Embassy rather than downloaded and is
        // vetted by the host's own cantonal office against a guarantee of up to CHF 30,000,
        // which adds weeks and belongs in the timeline advice.
        'switzerland' => [
            ['city' => 'London', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ No courier leg: the Regional Consular Centre that decides your file is in the same city', 'flag' => null],
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => 'M12 6JH',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2:30pm', 'rating' => '3.5', 'reviews' => 2439,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Shared VFS hub. Your file is couriered to London to be decided, adding 2 to 5 working days', 'flag' => null],
            ['city' => 'Edinburgh', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Convenient but not compulsory for Scotland. Couriered to London, adding 2 to 5 working days', 'flag' => null],
        ],

        // Embassy direct, like Poland, and even lighter: there is no operator and no booking
        // system of any kind. Not a portal, not e-Konsulat, nothing. You email the consular
        // inbox and an officer replies proposing a date, and the application form itself is a
        // Word document you print and sign by hand. The page must not describe this as a
        // calendar with different branding, because it is not comparable.
        //
        // Three cards: one bookable embassy and two warnings, which is the standing minimum
        // and also the honest count, because Luxembourg produces two distinct navigational
        // mistakes. The Edinburgh honorary consulate is the obvious one. Manchester is the
        // commoner one: 50 Devonshire Street North is a real, busy VFS centre serving several
        // other countries on this site, so it is what a Manchester applicant finds when they
        // search, and it will turn them away. Naming the building beats describing the
        // category, and it keeps this card identical in shape to Norway's.
        //
        // Rating is null on purpose, and this one is VERIFIED-BUT-WITHHELD rather than
        // unchecked. Do not go and research it again.
        //
        // 3.9 (39) was confirmed on 2026-12-28 for 27 Wilton Crescent SW1X 8SD, the address
        // on the card. It is still not published, which is the opposite of the Cardiff call
        // and for a different reason. Cardiff's 3.8 was withheld only because it was
        // unverified, and went up the moment it was confirmed. This one is confirmed and the
        // problem is the sample: 39 ratings against a published floor of 142 on this register
        // (Romania London), with the next ones at 212, 265 and 282. Nearly four times thinner
        // than anything else shown, so two or three unhappy visitors move the star by a third
        // of a point. On top of that, 39 reviews of an embassy mostly measure its diplomatic
        // and citizen-services counters, not a visa desk handling about 1,364 applications a
        // year, so it would not be measuring the thing the card implies either.
        //
        // If the count ever climbs past roughly 140 it becomes publishable on the same terms
        // as everything else here, and nothing but the sample size needs to change.
        'luxembourg' => [
            ['city' => 'London', 'address' => 'Embassy of Luxembourg, 27 Wilton Crescent, London SW1X 8SD', 'postcode' => 'SW1X 8SD',
                'hours' => 'By appointment, arranged by email', 'rating' => null, 'reviews' => null,
                'coversLabel' => 'The whole UK', 'covers' => 'One embassy for every UK applicant. No regional split and nothing to choose between',
                'note' => '✓ Application, biometrics, the fee at the counter and collection all happen here, and the officer who takes your file is in the building that decides it',
                'flag' => null],
            // Same building and same warning as Norway's third card, for a different reason.
            // Norway has an operator that simply does not serve Manchester; Luxembourg has no
            // operator at all. Either way this is the address a Manchester applicant finds
            // when they search for a visa centre, so naming it beats describing the category.
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => null,
                'hours' => 'No Luxembourg counter', 'rating' => null, 'reviews' => null,
                'coversLabel' => 'Not for Luxembourg', 'covers' => 'A real VFS centre handling other countries. Luxembourg has no operator contract with VFS, TLScontact or anyone else',
                'note' => '⚠ Do not book or turn up here. There is no centre to book and no slot to buy anywhere outside London, so agencies advertising priority Luxembourg appointments are selling something that does not exist',
                'flag' => 'gotcha', 'node' => false],
            ['city' => 'Edinburgh', 'address' => "Honorary Consulate, The Merchants' Hall, 22 Hanover Street, Edinburgh EH2 2EP", 'postcode' => null,
                'hours' => 'No visa counter', 'rating' => null, 'reviews' => null,
                'coversLabel' => 'Not for visas', 'covers' => 'Civil and community matters only. It cannot take an application, documents or biometrics',
                'note' => '⚠ Do not go here for an appointment. Scottish and Northern Irish applicants have to travel to London, so build that into the dates you propose',
                'flag' => 'gotcha', 'node' => false],
        ],

        // Embassy direct like Poland and Luxembourg, no operator and no service fee, but a
        // third booking shape again. Poland's portal books immediately; Luxembourg has no
        // portal at all; Romania's eVisa takes the form AND mandatory document uploads, an
        // officer reviews every upload and marks the file valid, and only then does a
        // self-service calendar unlock. Upload, be approved, then book yourself.
        //
        // TWO consulates process visas and the split is assigned, not chosen: eVisa derives
        // the consulate from the UK address entered. Scotland goes to LONDON, not to the
        // Edinburgh consulate, which is the counterintuitive part and the reason Edinburgh
        // and Birmingham share the third card. PER_COUNTRY had Romania as London-only, so a
        // Manchester applicant was being routed to London; these two rows fix that.
        //
        // London's rating was given as 4.5 (8,600) in the incoming research. That fails a
        // plausibility check on sight: no single consulate building carries 8,600 Google
        // reviews. Checked twice, it is 4.4 (142). Manchester was given as 3.8 on "roughly
        // 700 to 1,200" and called snapshot variance; a 70% spread is not variance, so it was
        // pinned independently to 3.8 (1,161).
        //
        // Payment method differs by building and is the most expensive detail here: London
        // takes card, Manchester is cash only. Someone routed to Manchester with only a card
        // is turned away having done everything else right.
        'romania' => [
            ['city' => 'London', 'address' => 'Consulate General, 1st Floor, Glen House, 22 Glenthorne Road, Hammersmith, London W6 0PP', 'postcode' => 'W6 0PP',
                'hours' => 'By appointment, booked through eVisa', 'rating' => '4.4', 'reviews' => 142,
                'coversLabel' => '4 regions plus Scotland', 'covers' => 'London, southern and eastern England, Wales, Northern Ireland and all of Scotland',
                'note' => '✓ Takes card, with cash only in exceptional cases. Scotland is assigned here rather than to the Edinburgh consulate, which does no visa work',
                'flag' => null],
            ['city' => 'Manchester', 'address' => 'Consulate General, 9 Cooper Street, Manchester M2 2FW', 'postcode' => 'M2 2FW',
                'hours' => 'By appointment, booked through eVisa', 'rating' => '3.8', 'reviews' => 1161,
                'coversLabel' => '6 regions', 'covers' => 'Greater Manchester, Cheshire, Cumbria, Lancashire, Merseyside, the North East and Yorkshire',
                'note' => '⚠ Cash only. There is no card facility here, so arriving with only a card means being turned away on the day',
                'flag' => null],
            // Both are real Romanian consulates and neither processes visas, which is exactly
            // why they mislead: the building exists, the flag is right, and an applicant in
            // Edinburgh or Birmingham reasonably assumes it serves them.
            ['city' => 'Birmingham and Edinburgh', 'address' => 'Romanian consulates that do not handle visas', 'postcode' => null,
                'hours' => 'No visa counter', 'rating' => null, 'reviews' => null,
                'coversLabel' => 'Not for visas', 'covers' => 'Consular services for Romanian citizens only. Both route visa applicants to London',
                'note' => '⚠ Do not apply or turn up here. Scotland is assigned to London, not to Edinburgh, however much closer Edinburgh looks',
                'flag' => 'gotcha', 'node' => false],
        ],

        // The first DUAL-OPERATOR country here. VFS Global and BLS International each run a
        // centre in London and a centre in Edinburgh, for the same destination, on separate
        // calendars with separate quotas. Four centres, two companies, two cities.
        //
        // This corrected our own OPERATORS row rather than the incoming research. It said
        // "Embassy direct (eZOV), NOT outsourced", which is wrong: Slovakia's foreign
        // ministry, on the London embassy's own Schengen page, says short-stay applications
        // go through a VFS or BLS centre in London or Edinburgh, booked directly with the
        // centre. Embassy-direct survives only for Type D and a few exempt categories. A
        // third-party source also claimed Manchester; the ministry says two cities, so no.
        //
        // The 'geo' and 'key' fields exist because of this country. Rows used to be keyed by
        // strtolower(city) on the way into SchengenCentreSeeder, so two rows called London
        // silently overwrote each other and a centre vanished with no error. 'geo' picks the
        // CITIES row for lat/lng, 'key' is the node_key suffix, and the VFS London row
        // deliberately has no key so it keeps the canonical schengen-centre-slovakia node
        // that already exists, rather than orphaning it.
        //
        // No rating here was researched. All four buildings are already verified under other
        // countries: the VFS pair under Portugal, the BLS pair under Spain.
        'slovakia' => [
            ['city' => 'London (VFS)', 'geo' => 'london', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment and no operator lock. Any of the four will take your file',
                'note' => '✓ No courier leg, and the embassy that decides your file is in the same city', 'flag' => null],
            ['city' => 'London (BLS)', 'geo' => 'london', 'key' => 'london-bls', 'address' => '20 St Andrew Street, London EC4A 3AG', 'postcode' => 'EC4A 3AG',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;3pm', 'rating' => '2.7', 'reviews' => 1894,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment and no operator lock. Any of the four will take your file',
                'note' => '✓ Same city and same decision as the VFS centre, on a completely separate calendar. Worth checking when VFS shows nothing', 'flag' => null],
            ['city' => 'Edinburgh (VFS)', 'geo' => 'edinburgh', 'key' => 'edinburgh-vfs', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment and no operator lock. Any of the four will take your file',
                'note' => '✓ Convenient but not compulsory for Scotland. Couriered to London, adding 2 to 5 working days', 'flag' => null],
            ['city' => 'Edinburgh (BLS)', 'geo' => 'edinburgh', 'key' => 'edinburgh-bls', 'address' => '6 Dock Place, Suite 1A, Edinburgh EH6 6LU', 'postcode' => 'EH6 6LU',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;3pm', 'rating' => '3.2', 'reviews' => 265,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment and no operator lock. Any of the four will take your file',
                'note' => '✓ Ten minutes from the VFS centre in Leith and on its own calendar, so check both before travelling south', 'flag' => null],
        ],

        // VFS Global in the same three buildings Portugal uses, so no rating here was
        // researched again. The fourth card is the Embassy, and it is on the page because of
        // what it is NOT.
        //
        // The operator note used to read "London/Manchester/Edinburgh; or embassy direct",
        // which invites the reading that an ordinary tourist can pick the embassy instead of
        // VFS. They cannot. Every Schengen state that outsources has to keep a direct
        // lodgement route open under the Visa Code, and that route is for EU, EEA and Swiss
        // family members, long-stay Type D, diplomatic cases and genuine emergencies. A
        // routine applicant who emails for a direct slot is sent back to VFS. It is a legal
        // carve-out, not a second queue, and the card says so.
        //
        // Deliberately NOT flagged gotcha. Red is reserved here for places that will turn you
        // away outright, which is why Poland's chancery, Norway's Manchester and Luxembourg's
        // Manchester carry it. The Embassy genuinely serves people, just a narrow set, and
        // marking it red would tell an EU family member to stay away from the one route that
        // is actually theirs. The note does the work instead.
        //
        // Embassy rating is null, and this is the Luxembourg call rather than the Cardiff one.
        // 4.4 (22) was reported alongside a confirmed current address. 22 ratings is thinner
        // again than Luxembourg's withheld 39, against a published floor of 142 on this
        // register, and 22 reviews of an embassy whose visa work is a narrow carve-out are
        // measuring its consular counter rather than anything an applicant here will meet.
        'slovenia' => [
            ['city' => 'London', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ The only one with no courier leg, since every file is decided in London anyway', 'flag' => null],
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => 'M12 6JH',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2:30pm', 'rating' => '3.5', 'reviews' => 2439,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Shared VFS hub. Your file is couriered to London to be decided, adding 2 to 5 working days', 'flag' => null],
            ['city' => 'Edinburgh', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Convenient but not compulsory for Scotland. Couriered to London, adding 2 to 5 working days', 'flag' => null],
            // node => false: a real place that does real visa work, but not work most readers
            // of this page qualify for, so it must never become a bookable centre.
            ['city' => 'Embassy of Slovenia', 'address' => '17 Dartmouth Street, Westminster, London SW1H 9BL', 'postcode' => null,
                'hours' => 'Mon 11am&ndash;4pm, Tue&ndash;Thu 11am&ndash;1pm, closed Friday', 'rating' => null, 'reviews' => null,
                'coversLabel' => 'Exempt categories only', 'covers' => 'Family of EU, EEA and Swiss citizens, long-stay Type D, diplomatic and genuine emergencies',
                'note' => 'Not a second queue for ordinary tourism. Every Schengen country that outsources must keep a direct route open, and this is Slovenia\'s: apply here only if one of the categories above is yours, or you will be sent back to VFS',
                'flag' => null, 'node' => false],
        ],

        // VFS Global in the same three buildings Portugal uses, so no rating was researched
        // again. The fourth card is the Embassy, and Austria's is a different animal from
        // Slovenia's, which is why the two pages must not share wording.
        //
        // Slovenia's Embassy is the Visa Code carve-out and nothing else: ordinary applicants
        // are sent back to VFS. Austria's genuinely takes ordinary short-stay applications
        // direct. What it is NOT is a shortcut. Appointments there are booked by email only,
        // there are very few each day, they run weeks ahead, and the Embassy itself tells
        // people to use VFS if they want an earlier date. So it is a real second route and
        // the slower one, which is the opposite of what someone hoping to skip VFS expects.
        //
        // The build plan said the Embassy runs walk-in windows, Tue-Thu 14:00-16:00 for
        // business and Mon/Fri 14:00-16:00 for Working Holiday, citing BMEIA London. That is
        // NOT on BMEIA's page and did not corroborate anywhere on 2026-12-28. What the
        // Embassy does publish is general hours of 9:00-12:00 with urgent enquiries 14:00 to
        // 16:00, which is the likely origin of it. Times are therefore not published here:
        // telling someone to turn up unannounced at a counter that works by prior email is
        // how a wasted trip happens. Working Holiday is also a national visa and its AU, NZ
        // and CA applicants are visa-exempt for short stays, so it is out of scope regardless.
        //
        // No rating. None was found for the Embassy rather than one being withheld, which is
        // a different reason from Luxembourg's and Slovenia's but the same outcome.
        'austria' => [
            // Business and conference applicants can walk in here with no appointment at all,
            // Tue/Wed/Thu 14:00-16:00, confirmed on VFS Global's own Austria London page. It
            // is the only zero-wait route found anywhere in this series. It belongs to THIS
            // building, not the Embassy: the build plan put these hours on the Embassy card
            // and that would have sent business applicants to Belgravia instead of Wilson
            // Street. The Mon/Fri Working Holiday window claimed alongside it still does not
            // corroborate, and is out of scope regardless, so only the business one is shown.
            ['city' => 'London', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ No courier leg, since every file is decided in London anyway. Applying for business or a conference? You can walk in here with no appointment, Tue to Thu 2pm to 4pm, outside UK and Austrian bank holidays', 'flag' => null],
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => 'M12 6JH',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2:30pm', 'rating' => '3.5', 'reviews' => 2439,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Shared VFS hub. Your file is couriered to London to be decided, adding 2 to 5 working days', 'flag' => null],
            ['city' => 'Edinburgh', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Convenient but not compulsory for Scotland. Couriered to London, adding 2 to 5 working days', 'flag' => null],
            ['city' => 'Embassy of Austria', 'address' => '18 Belgrave Mews West, London SW1X 8HU', 'postcode' => null,
                'hours' => 'By appointment, requested by email', 'rating' => null, 'reviews' => null,
                'coversLabel' => 'A real route, but the slow one', 'covers' => 'Takes ordinary short-stay applications direct, unlike most embassies on these pages',
                'note' => 'Appointments are requested by email, there are very few each day and they run weeks ahead. The Embassy itself points applicants to VFS for an earlier date, so use this only if you have a reason to',
                'flag' => null, 'node' => false],
        ],

        // TLScontact, in the same three buildings France and Germany use, so the ratings come
        // straight from the register above. The incoming research repeated BOTH of the errors
        // already caught on those two countries for these exact buildings, London as
        // 3.5 (8,524) and Edinburgh as EH3 9DR. Neither was re-trusted. That is now three
        // separate times the same two wrong figures have arrived attached to this address,
        // which is the whole argument for keeping a shared register.
        //
        // THREE centres, not two. OPERATORS said "London + Edinburgh" and that was wrong:
        // Belgium uses all three with free choice, confirmed 2026-12-28. Same class of stale
        // data as Slovakia's "embassy direct" and Romania's London-only. Belgium gains a
        // Manchester node as a result.
        //
        // The Embassy card is the strictest on the site and must not read like Austria's.
        // Austria's takes ordinary applications and is merely slow. Belgium's is the Visa Code
        // carve-out and its own guidance warns the waiting room is small and often booked out
        // months ahead even for the EU-family cases it exists for. Tourism and ordinary
        // family visits explicitly do not qualify, and visa questions are answered by email
        // only, never by phone. Not red: it serves real people, just a narrow set.
        'belgium' => [
            ['city' => 'London', 'address' => '18 Ryeland Boulevard, Ram Quarter, Wandsworth, London SW18 1UN', 'postcode' => 'SW18 1UN',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;3pm', 'rating' => '3.9', 'reviews' => 3748,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Same building France and Germany use, so the queue you see is not all Belgium applicants', 'flag' => null],
            ['city' => 'Manchester', 'address' => '1 Portland Street, Manchester M1 3BE', 'postcode' => 'M1 3BE',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;3pm', 'rating' => '3.8', 'reviews' => 2485,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Often quieter than London for slots, and shares the building with France and Germany', 'flag' => null],
            ['city' => 'Edinburgh', 'address' => 'Argyle House, 3 Lady Lawson Street, Edinburgh EH3 9DS', 'postcode' => 'EH3 9DS',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;3pm', 'rating' => '4.1', 'reviews' => 1026,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Best rated of the three. EH3 9DS, not 9DR: the wrong postcode is widely repeated online', 'flag' => null],
            ['city' => 'Embassy of Belgium', 'address' => '17 Grosvenor Crescent, London SW1X 7EE', 'postcode' => null,
                'hours' => 'By appointment, email only. No phone enquiries', 'rating' => null, 'reviews' => null,
                'coversLabel' => 'Narrow exemptions only', 'covers' => 'Third-country family of EU, EEA and Swiss citizens, diplomats on official business, documented emergencies',
                'note' => 'Not a faster route even for those it serves: the Embassy warns its waiting room is small and often booked months ahead. Tourism and ordinary family visits do not qualify and will be sent to TLScontact',
                'flag' => null, 'node' => false],
        ],

        // VFS Global in the same three buildings Portugal uses, so no rating was researched
        // again. The fourth card merges Bulgaria's two embassy-direct offices, and both the
        // merge and the missing rating are deliberate.
        //
        // Bulgaria is the first country here whose embassy carve-out is REGIONALLY SPLIT:
        // London covers most of the UK, the Edinburgh consulate at 3 Jackson's Entry covers
        // Scotland, Northern Ireland and four northern English counties. Every other
        // carve-out in the series has been a single office. They share one card because five
        // cards would drop the grid off the --four layout onto a 3+2 row, and would give the
        // mobile tab strip five tabs at 20% width each, where the longest label here is
        // "Embassy and Consulate". Four is the proven layout and the split is stated in the
        // card's own text instead of being implied by a fifth tile.
        //
        // Rating is null and this is a NEW reason, not the Luxembourg or Cardiff one. The
        // research offered 3.5 (1,150) for the London embassy and withheld Edinburgh at 27
        // reviews. A single card covering two different buildings cannot carry one building's
        // rating without implying it describes both, and "the figure must describe the thing
        // beside it" is the rule that caught Portugal's three wrong ratings. So neither is
        // shown. If the card is ever split back into two, London's 1,150 is well above the
        // 142 floor and would be publishable on verification.
        //
        // From 1 January 2027 the Consular Section stops taking visa applications on site
        // altogether, including the long-stay Type D files it used to handle, and everything
        // moves to VFS except family of Bulgarian and EU nationals. Confirmed on the
        // consulate's own London site. Written as the end state rather than as a countdown,
        // so the page stays true once the date passes.
        'bulgaria' => [
            ['city' => 'London', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ The only one with no courier leg, since every file is decided in London anyway', 'flag' => null],
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => 'M12 6JH',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2:30pm', 'rating' => '3.5', 'reviews' => 2439,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Shared VFS hub. Your file is couriered to London to be decided, adding 2 to 5 working days', 'flag' => null],
            ['city' => 'Edinburgh', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Convenient but not compulsory for Scotland. Couriered to London, adding 2 to 5 working days', 'flag' => null],
            ['city' => 'Embassy and Consulate', 'address' => "London SW7 5HL, or Edinburgh EH8 8PJ if you are in Scotland, Northern Ireland or the far north of England", 'postcode' => null,
                'hours' => 'By appointment, arranged by email', 'rating' => null, 'reviews' => null,
                'coversLabel' => 'Family members only', 'covers' => 'Family of Bulgarian and EU nationals. Split by where you live: London for most of the UK, Edinburgh for Scotland, Northern Ireland and four northern English counties',
                'note' => 'The only country here whose embassy route is regionally split. Everything else moved to VFS from January 2027, long-stay files included, so this is not a general alternative',
                'flag' => null, 'node' => false],
        ],

        // VFS Global in the same three buildings Portugal uses, so no rating was researched
        // again. The fourth card is the Embassy, family-only, same shape as Bulgaria's.
        //
        // THE SERVICE FEE DIFFERS BY CENTRE, which is a first across twenty countries here.
        // EUR33 in London, EUR36 in Manchester and Edinburgh, confirmed independently rather
        // than taken from the plan. It goes on the cards because it changes a decision: the
        // two regional centres cost MORE and also add courier days, so London is both the
        // cheaper and the faster option, which is the opposite of the usual trade-off where
        // a regional centre buys convenience at the cost of time.
        //
        // Every other page on this site states one service fee, and the cross-hub check added
        // after Bulgaria asserts exactly that. Croatia legitimately breaks it, so the check
        // needs to tolerate this page rather than this page being flattened to one number.
        'croatia' => [
            ['city' => 'London', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Cheaper AND faster: the VFS fee here is &euro;33 against &euro;36 elsewhere, and nothing is couriered because London decides every file anyway', 'flag' => null],
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => 'M12 6JH',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2:30pm', 'rating' => '3.5', 'reviews' => 2439,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Convenient if you are local, but the VFS fee is &euro;36 here rather than &euro;33, and your file is still couriered to London', 'flag' => null],
            ['city' => 'Edinburgh', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Same as Manchester on both counts: &euro;36 rather than &euro;33, and couriered to London to be decided', 'flag' => null],
            ['city' => 'Embassy of Croatia', 'address' => '21 Conway Street, London W1T 6BN', 'postcode' => null,
                'hours' => 'Mon&ndash;Thu 11am&ndash;2pm, by email request only', 'rating' => null, 'reviews' => null,
                'coversLabel' => 'Family members only', 'covers' => 'Spouses, children and dependants of Croatian, EU, EEA and Swiss nationals. London only, with no Manchester or Edinburgh equivalent',
                'note' => 'Narrow but genuinely worth having if it applies to you, because the government fee is waived on this route. Everyone else goes to VFS. The Edinburgh honorary consulate does no visa work at all',
                'flag' => null, 'node' => false],
        ],

        // FIRST ONE-CENTRE COUNTRY IN THE SERIES. Verified against VFS's own centre list
        // rather than taken from the plan: London is the only UK centre for Czechia.
        // Manchester handles sixteen other countries and Edinburgh nearly all of them, and
        // neither takes this one, so there is no regional option and no courier-to-London
        // pattern to describe because London is where it already is.
        //
        // The third card is the Czech Consulate General in Manchester, and it is RED on
        // purpose. It is a real career consulate with a Consul General, which is exactly why
        // a northern applicant would assume it takes visas, and its own site says short-stay
        // applications go to VFS London instead. "You will be turned away outright" is the
        // reserved meaning of the red flag and it is literally true here, which is the same
        // reading used for Norway's Manchester card.
        //
        // Carrying a rating on that card was considered and rejected: a score invites
        // comparison with the two cards above it, when the entire message is do not go.
        'czechia' => [
            ['city' => 'London', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm, collection 4pm&ndash;5:30pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => 'The only UK centre', 'covers' => 'Every UK applicant, wherever you live. There is no Manchester or Edinburgh option for Czechia',
                'note' => '✓ Decided in London too, so nothing is couriered anywhere and you are not waiting on a transfer', 'flag' => null],
            ['city' => 'Embassy of Czechia', 'address' => '26–30 Kensington Palace Gardens, London W8 4QY', 'postcode' => 'W8 4QY',
                'hours' => 'By email request only', 'rating' => '3.7', 'reviews' => 321,
                'coversLabel' => 'Exempt categories only', 'covers' => 'Family members of EU, EEA and Swiss nationals exercising free movement, diplomatic and service passport holders, official delegations, and urgent humanitarian cases',
                'note' => 'Optional even if it applies to you, and the government fee is waived on this route. Worth asking us first, because the family rule here is narrower than it sounds',
                'flag' => null, 'node' => false],
            ['city' => 'Consulate in Manchester', 'address' => '4 Brindley Road, Manchester M16 9HQ', 'postcode' => 'M16 9HQ',
                'hours' => 'Consular services by appointment, no visa counter', 'rating' => null, 'reviews' => null,
                'coversLabel' => 'Takes no visa applications', 'covers' => 'Nobody, for visa purposes. It is a real consulate and it does real consular work, but short-stay Schengen applications are not part of it',
                'note' => 'Do not travel here to lodge an application. The Consulate itself directs short-stay applicants to VFS in London, so you would be turned away after the journey',
                'flag' => 'gotcha', 'node' => false],
        ],

        // VFS Global, in the same three buildings Portugal uses, so the ratings come straight
        // from the shared register above rather than being researched again.
        //
        // Denmark's own difference is not the buildings, it is that the application and the
        // appointment live on two separate sites: the government fee and form on Denmark's
        // ApplyVisa, the biometrics slot and VFS's own fee here. Courier return is compulsory
        // outside London, which is why only Manchester and Edinburgh carry that note.
        'denmark' => [
            ['city' => 'London', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;3pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No regional split. Each centre runs its own calendar, so availability differs between them',
                'note' => '✓ The only centre where you can collect your passport in person rather than paying for courier return', 'flag' => null],
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => 'M12 6JH',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;3pm', 'rating' => '3.5', 'reviews' => 2439,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No regional split. Worth checking all three calendars, since they fill independently',
                'note' => '⚠ Courier return is compulsory here, an extra &euro;5 on top of the service fee', 'flag' => null],
            ['city' => 'Edinburgh', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;3pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No regional split. Worth checking all three calendars, since they fill independently',
                'note' => '⚠ Courier return is compulsory here, an extra &euro;5 on top of the service fee', 'flag' => null],
        ],

        // Poland is embassy-direct: no VFS, no TLScontact, no BLS, no GVCW, no service fee,
        // and exactly one building in the whole UK that takes a visa application.
        //
        // Three cards, one centre. The other two are display-only (node => false, so the
        // seeder never turns them into bookable SupplyNodes) and exist because the most
        // useful thing this page can do is stop someone travelling to the wrong address.
        // Poland's own guidance warns applicants away from Portland Place, and the honorary
        // consulates handle Polish-citizen civil matters with no visa jurisdiction at all.
        // They carry the gotcha flag so the warning renders red, the same treatment
        // Portugal's Edinburgh card uses.
        //
        // London's 3.1 (1,915) is the Consular Section's own Google listing at 10 Bouverie
        // Street, confirmed 2026-12-26: the listing names the consular section, the address
        // matches the one published here, and the role matches too. That is the test that
        // caught Portugal, where an address and a rating named different buildings.
        //
        // A second pin sits at the same address on 3.4 (78). Not used: same building, far
        // smaller sample, and mixing two pins for one place is how the Greece sub-pin problem
        // started. The 2.0 (642) on Portland Place is real but stays off the card, because a
        // score on a "do not come here" card invites it to be read as an option being
        // compared. Its own reviews say much of that 2.0 comes from applicants who went to
        // the wrong building, which is the warning this card exists to prevent.
        'poland' => [
            // 9am to 3:30pm is the visa section specifically. The building itself runs 8am to
            // 6pm for general consular business, which is not the window that matters here.
            ['city' => 'London', 'address' => 'Consular Section, 10 Bouverie Street, London EC4Y 8AX', 'postcode' => 'EC4Y 8AX',
                'hours' => 'Mon&ndash;Fri 9am&ndash;3:30pm', 'rating' => '3.1', 'reviews' => 1915,
                'coversLabel' => 'The whole UK', 'covers' => 'One consulate for every UK applicant. No regional split and nothing to choose between',
                'note' => '✓ Visas, biometrics and passport return all happen here, and the consul who takes your file is the one who decides it. Closed on Polish public holidays as well as UK ones, and around holidays the counter can open for as little as two hours even when the building is open, so check before you travel', 'flag' => null],
            ['city' => 'Portland Place', 'address' => 'Embassy of Poland, 47 Portland Place, London W1B 1JH', 'postcode' => 'W1B 1JH',
                'hours' => 'No visa counter', 'rating' => null, 'reviews' => null,
                'coversLabel' => 'Not for visas', 'covers' => 'The diplomatic chancery. Poland&rsquo;s own guidance tells visa applicants not to come here',
                'note' => '⚠ Do not go here for an appointment. It takes no applications and no biometrics, and you will be turned away',
                'flag' => 'gotcha', 'node' => false],
            ['city' => 'Honorary consulates', 'address' => 'Edinburgh, Manchester and Belfast', 'postcode' => null,
                'hours' => 'No visa counter', 'rating' => null, 'reviews' => null,
                'coversLabel' => 'Not for visas', 'covers' => 'Civil matters for Polish citizens only, such as documents and registrations',
                'note' => '⚠ No visa jurisdiction anywhere outside London, whichever city you live in',
                'flag' => 'gotcha', 'node' => false],
        ],

        // TLScontact, in the exact same three buildings as France. Germany is simply another
        // country processed inside them, so the ratings here are the same Google listings and
        // must stay in step: re-pull one country's and you re-pull the other's, or two copies
        // of one listing quietly diverge. France carries the matching note.
        //
        // Both figures were already hard-won. Incoming research for Germany repeated London
        // as 3.5 (8,522), which is the untraceable number France's correction rejected, and
        // Edinburgh as EH3 9DR, which turned out to be the seeder's city-centre placeholder
        // leaking into a real address. Shared buildings mean the answers already exist here.
        //
        // Jurisdiction is NOT France's free choice, despite the shared addresses. Scotland is
        // locked to Edinburgh. England outside five northern counties, plus Wales and NI, may
        // use London or Manchester. Those five northern counties split by visa type: short
        // stay to London or Manchester, long stay to Edinburgh.
        'germany' => [
            ['city' => 'London', 'address' => '18 Ryeland Boulevard, Ram Quarter, Wandsworth, London SW18 1UN', 'postcode' => 'SW18 1UN',
                'hours' => 'Mon&ndash;Fri 7:30am&ndash;3:30pm', 'rating' => '3.9', 'reviews' => 3748,
                'coversLabel' => 'England, Wales and NI', 'covers' => 'Everywhere the London Embassy covers, which is England bar five northern counties, plus Wales and Northern Ireland',
                'note' => '✓ Free choice between here and Manchester if the London Embassy governs where you live', 'flag' => null],
            ['city' => 'Manchester', 'address' => '1 Portland Street, Manchester M1 3BE', 'postcode' => 'M1 3BE',
                'hours' => 'Mon&ndash;Fri 7:30am&ndash;4pm', 'rating' => '3.8', 'reviews' => 2485,
                'coversLabel' => 'England, Wales and NI', 'covers' => 'The same applicants London covers. Either centre is fine, and both route to the same Embassy',
                'note' => '✓ Interchangeable with London, so pick on convenience rather than speed', 'flag' => null],
            ['city' => 'Edinburgh', 'address' => 'Argyle House, 3 Lady Lawson Street, Edinburgh EH3 9DS', 'postcode' => 'EH3 9DS',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '4.1', 'reviews' => 1026,
                'coversLabel' => 'Scotland only', 'covers' => 'Scottish residents must use Edinburgh. It also takes long-stay applications from the five northern English counties',
                'note' => '✓ Same service and the same timescale as the other two. The difference is who may use it, not how good it is', 'flag' => null],
        ],

        // Global Visa Center World, not VFS, though GVCW rents counters inside VFS's own
        // buildings: the same 66 Wilson Street, Ardwick and Leith addresses the other
        // countries use, with VFS holding the lease and running building security.
        //
        // London's rating is the building pin, 3.6 (4,706), deliberately. A separate
        // "Greece Visa Application Centre" sub-pin exists at 2.5 (201), and it is not used:
        // it sits on a different postcode (EC2A 2JX), predates GVCW taking over from VFS in
        // 2019 so its reviews mix two operators, and has no corroborating source. Manchester
        // and Edinburgh have no Greece sub-pin at all and use their building pins, so taking
        // London's sub-pin would mean two different methods inside one set of three.
        //
        // Only London decides. Manchester and Edinburgh courier files there, and the 5
        // working days that costs is the longest buffer of any country here.
        'greece' => [
            ['city' => 'London', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 9am&ndash;1pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => 'Apply near where you live', 'covers' => 'No postcode rule, but your centre is fixed once you book and paid for',
                'note' => '✓ The only centre you can collect from in person, 4pm to 5pm, and the only one offering Premium Passback', 'flag' => null],
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => 'M12 6JH',
                'hours' => 'Mon&ndash;Fri 9am&ndash;2pm', 'rating' => '3.5', 'reviews' => 2439,
                'coversLabel' => 'Apply near where you live', 'covers' => 'No postcode rule, but your centre is fixed once you book and paid for',
                'note' => '⚠ Add 5 working days for the courier leg to London, and your passport comes back by courier only', 'flag' => null],
            ['city' => 'Edinburgh', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 9am&ndash;2pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Apply near where you live', 'covers' => 'No postcode rule, but your centre is fixed once you book and paid for',
                'note' => '⚠ Add 5 working days for the courier leg to London, and your passport comes back by courier only', 'flag' => null],
        ],

        // BLS International. The consular split is Spanish law (Real Decreto, 5 April 2019),
        // not operator policy, so applying outside your own area means being turned away.
        //
        // Checked 2026-12-26 for the fault that broke all three Portugal centres, where an
        // address named the visa centre and the rating beside it named the consulate. All
        // three clear: the consulates are at 20 Draycott Place (London), 70 Spring Gardens
        // (Manchester) and 63 North Castle Street (Edinburgh), none of them these buildings.
        //
        // The ratings themselves are unverified rather than verified. Nothing found beat
        // them, but nothing corroborated them either: the aggregator that cleanly confirmed
        // France's London figure returned a smaller, conflicting sample here. Spain is the
        // hardest set to confirm because BLS uses its own buildings, so unlike the shared
        // VFS hubs there is no second country's listing to cross-check against. Treat a
        // future challenger the same way: replace these only for a figure whose star
        // breakdown sums to its own review count, which is the test France's 3.9 passed.
        'spain' => [
            ['city' => 'London', 'address' => '20 St Andrew Street, London EC4A 3AG', 'postcode' => 'EC4A 3AG',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;1:30pm', 'rating' => '2.7', 'reviews' => 1894,
                'coversLabel' => 'Southern UK', 'covers' => 'Greater London and the City, southern England, East Anglia, South West, Channel Islands, Gibraltar, UK Overseas Territories',
                'note' => '✓ The only centre where you can collect your passport in person instead of paying for courier return', 'flag' => null],
            ['city' => 'Manchester', 'address' => 'Unit 1, 205 Chapel Street, Salford M3 5PF', 'postcode' => 'M3 5PF',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;1:30pm', 'rating' => '3.0', 'reviews' => 1345,
                'coversLabel' => 'Midlands, North and Wales', 'covers' => 'Wales, Isle of Man, North West, Yorkshire, East and West Midlands',
                'note' => '⚠ Bring a compliant photo. A retake on site is charged at £10, and passport return is by courier only (£29.99)', 'flag' => null],
            ['city' => 'Edinburgh', 'address' => '6 Dock Place, Suite 1A, Edinburgh EH6 6LU', 'postcode' => 'EH6 6LU',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;12:30pm', 'rating' => '3.2', 'reviews' => 265,
                'coversLabel' => 'Scotland, NI and the North East', 'covers' => 'All of Scotland, Northern Ireland, Cumbria, Durham, Northumberland, Tyne &amp; Wear, Tees Valley',
                'note' => '⚠ Shortest submission window of the three, closing at 12:30pm, and passport return is by courier only (£29.99)', 'flag' => null],
        ],

        // VFS Global, and the first FIVE-centre country here. London, Birmingham, Manchester
        // and Edinburgh are the same four buildings Netherlands uses, and Cardiff is the fifth,
        // the same shared VFS-India building Iceland and Lithuania also sit inside. No
        // catchment on any of them: the Embassy in London decides every file regardless of
        // which centre submitted it.
        //
        // Birmingham's rating is kept at Netherlands' own verified 3.6 (2,136) rather than the
        // 3.6 (2,140) this build independently re-pulled: four reviews of drift on the same
        // listing, not a second figure, and the two countries must now be re-pulled together.
        // Cardiff's 3.8 (282) is the same confirmed Iceland figure.
        //
        // Two things are genuinely Estonia's own. A pre-form, Eelviisataotlus, on the Ministry
        // of Foreign Affairs' own portal has to be completed before VFS will take a booking;
        // it issues a reference number rather than taking a fee, so it is lighter than Denmark's
        // ApplyVisa but still a real prerequisite, not a formality to skip. And the appeal
        // deadline is 10 calendar days from notification, the tightest of any country here,
        // shortened from 30 days on 18 July 2025.
        'estonia' => [
            ['city' => 'London', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the five will take your file',
                'note' => '✓ No courier leg: the Embassy that decides your file is in the same city', 'flag' => null],
            ['city' => 'Birmingham', 'address' => '2nd Floor, 5–14 South Road, Smethwick B67 7BN', 'postcode' => 'B67 7BN',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2:30pm', 'rating' => '3.6', 'reviews' => 2136,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the five will take your file',
                'note' => '✓ Shared VFS hub. Couriered to London to be decided, adding 2 to 5 working days', 'flag' => null],
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => 'M12 6JH',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2:30pm', 'rating' => '3.5', 'reviews' => 2439,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the five will take your file',
                'note' => '✓ Shared VFS hub. Couriered to London to be decided, adding 2 to 5 working days', 'flag' => null],
            ['city' => 'Edinburgh', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the five will take your file',
                'note' => '✓ Convenient but not compulsory for Scotland. Couriered to London, adding 2 to 5 working days', 'flag' => null],
            ['city' => 'Cardiff', 'address' => '19 Newport Road, Cardiff CF24 0AA', 'postcode' => 'CF24 0AA',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '3.8', 'reviews' => 282,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the five will take your file',
                'note' => '✓ One of only three countries this shared building takes, alongside Lithuania and Iceland', 'flag' => null],
        ],

        // VFS Global, the same three shared Portugal buildings, so the ratings come from the
        // register rather than fresh research. Back to the standard three-centre shape after
        // Czechia's one and Estonia's five broke it in each direction.
        //
        // Finland's own pre-form is lighter even than Estonia's Eelviisataotlus: no named
        // security-referral body in the research, so the processing section stays generic
        // rather than borrowing PBGB/KAPO, which has no Finnish equivalent on file.
        //
        // The appeal is the slowest and most expensive built so far and also the fairest: 30
        // days to the Ministry in Helsinki, EUR255, Finnish or Swedish only (no English route,
        // a first here), a further 30 days to the Helsinki Administrative Court for EUR310, and
        // both fees refunded in full if the review or appeal succeeds.
        'finland' => [
            ['city' => 'London', 'address' => '66 Wilson Street, London EC2A 2BT', 'postcode' => 'EC2A 2BT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;4pm', 'rating' => '3.6', 'reviews' => 4706,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ No courier leg: the Embassy that decides your file is in the same city', 'flag' => null],
            ['city' => 'Manchester', 'address' => '50 Devonshire Street North, Manchester M12 6JH', 'postcode' => 'M12 6JH',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2:30pm', 'rating' => '3.5', 'reviews' => 2439,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Shared VFS hub. Couriered to London to be decided, adding 2 to 5 working days', 'flag' => null],
            ['city' => 'Edinburgh', 'address' => "1 Rennie's Isle, Leith, Edinburgh EH6 6QT", 'postcode' => 'EH6 6QT',
                'hours' => 'Mon&ndash;Fri 8:30am&ndash;2pm', 'rating' => '3.3', 'reviews' => 1351,
                'coversLabel' => 'Open to any UK resident', 'covers' => 'No catchment area, any of the three will take your file',
                'note' => '✓ Convenient but not compulsory for Scotland. Couriered to London, adding 2 to 5 working days', 'flag' => null],
        ],
    ];

    /** Operator name for a destination, or null if we have no row for it. */
    public static function operator(string $slug): ?string
    {
        return self::OPERATORS[$slug][0] ?? null;
    }

    /** Live booking URL for a destination, or null. */
    public static function bookingUrl(string $slug): ?string
    {
        return self::OPERATORS[$slug][1] ?? null;
    }

    /**
     * Centres for a destination, in display order. Empty when the country has no hub page
     * built yet, which callers should treat as "fall back to the generic city list".
     *
     * @return list<array<string, mixed>>
     */
    public static function centres(string $slug): array
    {
        return self::CENTRES[$slug] ?? [];
    }

    /** City keys for a destination, for the centre seeder. Empty when none are defined. */
    public static function cityKeys(string $slug): array
    {
        return array_map(static fn (array $c): string => strtolower($c['city']), self::centres($slug));
    }
}
