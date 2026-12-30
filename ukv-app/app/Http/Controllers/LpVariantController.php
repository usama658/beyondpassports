<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Support\LpAssembler;
use App\Support\SlotTiles;
use Illuminate\Http\Response;

/**
 * Serves the lp-v2 money page (public/lp-v2-preview.html) at its keyword URLs.
 *
 * The file is a STANDALONE static document (its own <head>, no Blade layout), so it does
 * not inherit the site-wide head. This controller stitches in the canonical
 * partials.analytics-head (GTM + GA4 + Clarity + consent) at serve time — single source of
 * truth, so future analytics/consent changes apply here automatically without editing the
 * static file. It also swaps the hero block per keyword variant.
 *
 * Default hero (services-uk) passes a variant key that is NOT in config('ukv.lp_variants'),
 * so the swap is skipped and the file's baked-in hero is served as-is. Copy for the real
 * variants lives in config('ukv.lp_variants.<key>'); the anchors it replaces are in
 * config('ukv.lp_default_hero').
 */
class LpVariantController extends Controller
{
    public function show(string $variant = 'services-uk'): Response
    {
        $path = public_path('lp-v2-preview.html');
        abort_unless(is_file($path), 404);
        $html = (string) file_get_contents($path);

        // Per-variant hero swap (skipped for the default/services hero, which isn't a variant key).
        //
        // :price resolves from one config key before anything reads these strings. It has to
        // happen here rather than in the config file because $d['meta'] is BOTH the anchor
        // matched against the baked HTML and, for the default variant, the text served, so
        // the resolved form is what must match. Typing the figure into each string instead
        // is what let it drift to GBP39 against a GBP49 page.
        $price = (string) config('ukv.lp_entry_price', '49');
        $fill = static function (?array $copy) use ($price): ?array {
            if (! is_array($copy)) {
                return $copy;
            }

            return array_map(
                static fn ($s) => is_string($s) ? str_replace(':price', $price, $s) : $s,
                $copy
            );
        };

        $d = $fill(config('ukv.lp_default_hero'));
        $v = $fill(config("ukv.lp_variants.$variant"));
        if (is_array($v)) {
            $gold = '<span style="font-style:italic;color:var(--gold)">';
            $html = strtr($html, [
                '<title>'.$d['title'].'</title>'            => '<title>'.$v['title'].'</title>',
                'content="'.$d['meta'].'"'                  => 'content="'.$v['meta'].'"',
                $d['h1_lead'].$gold.$d['h1_gold'].'</span>' => $v['h1_lead'].$gold.$v['h1_gold'].'</span>',
                $d['hook']                                  => $v['hook'],
                $d['sub']                                   => $v['sub'],
            ]);
        }

        // Canonical + Open Graph, built per request rather than baked into the shared file.
        // That file serves five keyword URLs, so a hardcoded canonical would declare four of
        // them duplicates of the fifth and undo the whole point of having variants. This one
        // is self-referencing, so every variant is correct and a new one needs no new config.
        // The page stays noindex either way; this is simply ready for the go-live decision.
        $title = is_array($v) ? $v['title'] : $d['title'];
        $desc = is_array($v) ? $v['meta'] : $d['meta'];
        $canonical = url()->current();
        $ogImg = asset('images/og-default.jpg');
        $headTags = '<link rel="canonical" href="'.e($canonical).'">'
            .'<meta property="og:type" content="website">'
            .'<meta property="og:url" content="'.e($canonical).'">'
            .'<meta property="og:title" content="'.e($title).'">'
            .'<meta property="og:description" content="'.e($desc).'">'
            .'<meta property="og:image" content="'.e($ogImg).'">'
            .'<meta name="twitter:card" content="summary_large_image">';
        $html = str_replace('</head>', $headTags.'</head>', $html);

        // Hydrate the per-country "slots open" tiles from the real weekly pool (SlotBoard),
        // same mechanism as the /schengen-visa/{country} pages (see App\Support\SlotTiles).
        // lp-v2 has no single page country, so each tile is keyed by its own fbOpen('Country',..).
        if (config('ukv.slots.dynamic')) {
            $html = SlotTiles::hydrate($html);
        }

        // Inject the canonical site-wide analytics/consent head, the shared modal flow
        // (full country picker, since lp-v2 is not locked to one destination), and lead
        // attribution — single source of truth via LpAssembler (see app/Support/LpAssembler.php).
        $html = LpAssembler::inject($html, null);

        return response($html, 200)->header('Content-Type', 'text/html; charset=UTF-8');
    }
}
