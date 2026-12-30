<?php
// app/Support/LpAssembler.php
declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\View;

final class LpAssembler
{
    /**
     * Inject the site-wide head, the shared modal flow (+ country-lock shim), lead attribution,
     * and optionally per-page JSON-LD.
     *
     * The static landing pages carry no structured data of their own, so the caller passes the
     * nodes it wants emitted (Service, BreadcrumbList). Doing it here — rather than editing every
     * static file — means the country money pages inherit the same publisher entity
     * (@id #organization) as every Blade page, so the graph stays one entity, not seven.
     *
     * @param  array<int,array<string,mixed>>|null  $schema  JSON-LD nodes
     */
    public static function inject(string $html, ?array $flowDest = null, ?array $schema = null): string
    {
        // 0. Pricing section toggle. Must run before anything else inserts markup, so the
        //    block boundaries are still the ones the static file shipped with.
        $html = self::applyPricingToggle($html);

        // 0b. Country social description, rewritten rather than trusted from the file.
        $html = self::applyCountrySocialDescription($html, $flowDest);

        // 1. analytics/consent head right after <head>
        $head = View::make('partials.analytics-head')->render();
        if (($pos = stripos($html, '<head>')) !== false) {
            $at = $pos + strlen('<head>');
            $html = substr($html, 0, $at).$head.substr($html, $at);
        }

        // 2. per-page JSON-LD, last thing in <head> (after the static file's own canonical/OG)
        if (! empty($schema)) {
            $blocks = '';
            foreach ($schema as $node) {
                $blocks .= '<script type="application/ld+json">'
                    .json_encode($node, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                    .'</script>';
            }
            if (($hpos = stripos($html, '</head>')) !== false) {
                $html = substr($html, 0, $hpos).$blocks.substr($html, $hpos);
            }
        }

        // 3. BP_FLOW_DEST shim + shared flow + utm-capture, right before </body>
        $dest = (is_array($flowDest) && isset($flowDest['dest'], $flowDest['iso']))
            ? ['dest' => $flowDest['dest'], 'iso' => $flowDest['iso']]
            : null;
        $shim = '<script>window.BP_FLOW_DEST='
            .($dest ? json_encode($dest, JSON_UNESCAPED_SLASHES) : 'null')
            .';window.UKV_SKIP_READINESS='
            .(config('ukv.appointment_form.skip_readiness') ? 'true' : 'false')
            .';window.UKV_SKIP_PURPOSE='
            .(config('ukv.eligibility_form.skip_purpose') ? 'true' : 'false')
            .';</script>';
        $flow = View::make('partials.lp-flow')->render();
        $utm  = View::make('partials.utm-capture')->render();

        if (($bpos = strripos($html, '</body>')) !== false) {
            $html = substr($html, 0, $bpos).$shim.$flow.$utm.substr($html, $bpos);
        }

        // 3b. Hero-form switch: swap the baked default flow (variant '1': country -> stopper ->
        // timing -> phone) for the locked short-form variant ('2': country -> name+phone only),
        // the single-screen variant ('3': destination+name+phone together, destination opens a
        // picker overlay), or the locked two-doors variant ('5': "what do you need?" intent step
        // -> country -> name+phone, chosen over the earlier '4' exploration — see
        // [[hero-form-variants]]) between the HERO_FORM_V1 markers baked mid-body into each
        // static country/lp-v2 file. Files not yet wrapped with the markers are left untouched
        // either way. Flip with UKV_HERO_FORM_VARIANT — no redeploy of the static files needed.
        $heroVariantPartial = match (config('ukv.hero_form.variant')) {
            '2' => 'partials.hero-form-variant2',
            '3' => 'partials.hero-form-variant3',
            '5' => 'partials.hero-form-variant5',
            default => null,
        };
        if ($heroVariantPartial !== null) {
            $startMark = '<!--HERO_FORM_V1_START-->';
            $endMark = '<!--HERO_FORM_V1_END-->';
            $sPos = strpos($html, $startMark);
            $ePos = $sPos !== false ? strpos($html, $endMark, $sPos) : false;
            if ($sPos !== false && $ePos !== false) {
                $before = substr($html, 0, $sPos + strlen($startMark));
                $after = substr($html, $ePos);
                $variantHtml = View::make($heroVariantPartial)->render();
                $html = $before.$variantHtml.$after;
            }
        }

        // 4. Tenure toggle: strip the baked "since 2019" team line on static pages when off.
        if (! config('ukv.stats.show_tenure')) {
            $html = str_replace(' since 2019', '', $html);
        }

        return $html;
    }

    /**
     * Remove the priced cards from the landing-page pricing section, on every landing page.
     *
     * ONE SWITCH FOR ALL OF THEM. Every landing page is served through inject(): the five
     * lp-v2 keyword URLs and the eight /schengen-visa/{country} pages. Doing it here means
     * none of the nine static files is edited, so they cannot drift apart, and any landing
     * page added later inherits the same behaviour without being touched.
     *
     * Three blocks go: .tiers (the three service tiers) and BOTH copies of the refusal card,
     * .rr-d for desktop and .rr-m for mobile. Removing only the desktop one leaves every
     * price intact on a phone, which is what the first draft of this did.
     *
     * The two page families do not share a heading structure. lp-v2 has an H2 reading
     * "Schengen visa consultancy fees" with the price on a separate <p class=lpsub>; the
     * country pages never got that rename and still carry the price AS the H2. Matching from
     * the eyebrow through the H2, with the lpsub optional, normalises both to the same
     * output while preserving each page's own H2 attributes, so neither family changes size,
     * colour or weight.
     */
    private static function applyPricingToggle(string $html): string
    {
        if (config('ukv.lp_show_pricing', false)) {
            return $html;
        }

        foreach ([
            '~<div class=tiers\b[^>]*>~i',
            '~<div class=rr-d\b[^>]*>~i',
            '~<div class=rr-m\b[^>]*>~i',
        ] as $openRe) {
            $html = self::dropElement($html, $openRe);
        }

        $sub = '<p class=lpsub>We look at your case first, '
            .'<span style="font-style:italic;color:var(--gold)">with no obligation.</span></p>';

        return (string) preg_replace(
            '~(<span class=eyebrow>)Pricing(</span>\s*<h2\b[^>]*>).*?(</h2>)(?:\s*<p class=lpsub>.*?</p>)?~s',
            '${1}How we work${2}Working with a senior Schengen visa consultant${3}'.$sub,
            $html,
            1
        );
    }

    /**
     * Drop one element and everything nested inside it, counting <div> depth.
     *
     * Returns the input untouched if the tag is absent or the nesting does not resolve, so a
     * later edit to a static file can only fail to hide something, never truncate the page.
     */
    private static function dropElement(string $html, string $openRe): string
    {
        if (! preg_match($openRe, $html, $m, PREG_OFFSET_CAPTURE)) {
            return $html;
        }

        $start = $m[0][1];
        $i = $start + strlen($m[0][0]);
        $depth = 1;

        while ($depth > 0 && preg_match('~<(/?)div\b~i', $html, $tag, PREG_OFFSET_CAPTURE, $i)) {
            $depth += $tag[1][0] === '/' ? -1 : 1;
            $i = $tag[0][1] + strlen($tag[0][0]);
        }

        if ($depth !== 0 || ($end = strpos($html, '>', $i)) === false) {
            return $html;
        }

        return substr($html, 0, $start).substr($html, $end + 1);
    }

    /**
     * Rewrite og:description and twitter:description on the country landing pages.
     *
     * The eight static files each baked their own copy, and all eight said: "We watch the
     * {operator} calendar in London, Manchester and Edinburgh and take the earliest date.
     * GBP138 total, GBP89 only after your appointment is booked."
     *
     * Three things wrong with that, which is why it is generated here rather than patched
     * once in each file:
     *   1. the slot-watching claim is the one Section E removed from the page body, so it
     *      was still being served to Google, Facebook and WhatsApp previews after the body
     *      had been cleaned;
     *   2. "London, Manchester and Edinburgh" is not true for every country;
     *   3. it advertised the Full Service tier, which the pricing toggle removes from the
     *      page, so the preview promised a product the page no longer shows.
     *
     * Generating it means the eight files cannot drift apart again and a ninth country
     * inherits the correct text for free. Only the country pages pass $flowDest, so the
     * lp-v2 keyword URLs are untouched; their og:description is built in
     * LpVariantController from the variant config.
     */
    private static function applyCountrySocialDescription(string $html, ?array $flowDest): string
    {
        $dest = is_array($flowDest) ? trim((string) ($flowDest['dest'] ?? '')) : '';
        if ($dest === '') {
            return $html;
        }

        $text = $dest.' Schengen visa help from the UK. Documents checked before you apply, '
            .'appointment guidance, and a named consultant on your case. Reply in 30 minutes.';
        $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

        foreach ([
            '~(<meta property="og:description" content=")[^"]*(")~i',
            '~(<meta name="twitter:description" content=")[^"]*(")~i',
        ] as $re) {
            $html = (string) preg_replace($re, '${1}'.$text.'${2}', $html, 1);
        }

        return $html;
    }
}
