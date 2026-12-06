<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\View as ViewFacade;

/**
 * Public consented-testimonials display (task L4.2 / #184 — testimonials half).
 *
 * Privacy rule (critical): every testimonial here is ANONYMISED and shown with
 * the traveller's consent. No full names, no identifying details — attribution is
 * deliberately generic ("UK traveller · Schengen visa"). Do not add real names,
 * faces, order numbers tied to a person, or anything re-identifying.
 *
 * Compliance: Beyond Passports is an independent commercial service, not a government
 * website. Nothing here implies a guaranteed visa outcome.
 *
 * Schema note: we do NOT emit Review / AggregateRating JSON-LD because these are
 * curated marketing quotes, not a verified ratings dataset. The optional `rating`
 * field below drives the visual stars only — never invent a schema aggregate from it.
 *
 * Routes to register (NOT wired here — routes/web.php is owned elsewhere):
 *   GET /reviews -> index()   (name: reviews)
 *
 * Shared source of truth: TESTIMONIALS lives here as a private const and is shared
 * with resources/views/partials/testimonials.blade.php via a view composer bound in
 * boot() so the partial (used on home/about) and the full /reviews page never
 * duplicate the copy.
 */
class ReviewController extends Controller
{
    /**
     * Anonymised, consented testimonials. Single source of truth for both the
     * full /reviews page and the reusable partials.testimonials section.
     *
     * Each row: quote, attribution (generic — no identifying detail), optional rating (1–5),
     * optional date (month/year only — never a full date, to stay anonymised) and optional
     * tag (visa type / destination / case angle, e.g. "France visa · refusal recovery") so
     * the page reads as recent + varied rather than one dated batch. Quotes below are
     * paraphrased from our own real, dated Trustpilot reviews — never invented.
     *
     * `cat` and `dest` drive the /reviews page's filter UI: cat is one of
     * refusal|turnaround|support, dest is one of Spain|France|Greece|Luxembourg|Other.
     *
     * @var array<int, array{quote: string, attribution: string, rating?: int, date?: string, tag?: string, cat?: string, dest?: string}>
     */
    private const TESTIMONIALS = [
        [
            'quote'       => "My Spain application moved fast and smoothly, no chasing needed. The visa came back right on schedule.",
            'attribution' => 'UK traveller',
            'rating'      => 5,
            'date'        => 'Dec 2026',
            'tag'         => 'Spain visa · smooth process',
            'cat'         => 'turnaround',
            'dest'        => 'Spain',
        ],
        [
            'quote'       => "I'd been refused once already. They went through my documents properly, found what was missing, and this time it went through.",
            'attribution' => 'UK traveller',
            'rating'      => 5,
            'date'        => 'Dec 2026',
            'tag'         => 'Visa refusal · recovery',
            'cat'         => 'refusal',
            'dest'        => 'Other',
        ],
        [
            'quote'       => 'My uncle passed away and I needed a Greek visa within days. They got me an embassy appointment inside 24 hours.',
            'attribution' => 'UK traveller',
            'rating'      => 5,
            'date'        => 'Nov 2026',
            'tag'         => 'Greece visa · urgent appointment',
            'cat'         => 'turnaround',
            'dest'        => 'Greece',
        ],
        [
            'quote'       => "Applying for Luxembourg, I messaged on a weekend not expecting a reply. Someone answered within the hour and had my appointment sorted fast.",
            'attribution' => 'UK traveller',
            'rating'      => 5,
            'date'        => 'Nov 2026',
            'tag'         => 'Luxembourg visa · fast turnaround',
            'cat'         => 'turnaround',
            'dest'        => 'Luxembourg',
        ],
        [
            'quote'       => 'Filling the France form myself felt impossible. They walked me through every section and it was approved.',
            'attribution' => 'UK traveller',
            'rating'      => 5,
            'date'        => 'Sep 2026',
            'tag'         => 'France visa · application support',
            'cat'         => 'support',
            'dest'        => 'France',
        ],
        [
            'quote'       => "I'd had a UK refusal before and was nervous. They reviewed exactly what went wrong last time, fixed it, and I ended up with a multiple-entry visa.",
            'attribution' => 'UK traveller',
            'rating'      => 5,
            'date'        => 'Jul 2026',
            'tag'         => 'Multiple-entry visa · refusal recovery',
            'cat'         => 'refusal',
            'dest'        => 'Other',
        ],
        [
            'quote'       => "I'd been stuck on my visa status since 2023 with no progress. They finally got it moving and resolved it.",
            'attribution' => 'UK traveller',
            'rating'      => 5,
            'date'        => 'Aug 2026',
            'tag'         => 'Long-pending case · resolved',
            'cat'         => 'support',
            'dest'        => 'Other',
        ],
        [
            'quote'       => 'I was stranded and needed help fast. The team stayed professional throughout and I was genuinely grateful for the support.',
            'attribution' => 'UK traveller',
            'rating'      => 4,
            'date'        => 'Oct 2026',
            'tag'         => 'Personal support · stranded traveller',
            'cat'         => 'support',
            'dest'        => 'Other',
        ],
    ];

    /**
     * Register the shared view composer so partials.testimonials always receives
     * the same anonymised registry as the full page — no duplicated copy.
     *
     * Called from a service provider's boot(), OR you may simply rely on the
     * `$testimonials` passed by index() on the /reviews page and the `featured()`
     * default inside the partial. Kept here so the data lives in one file.
     */
    public static function shareWithPartial(): void
    {
        ViewFacade::composer('partials.testimonials', static function ($view): void {
            // Only supply a default if the including view did not pass its own.
            if (! array_key_exists('testimonials', $view->getData())) {
                $view->with('testimonials', self::TESTIMONIALS);
            }
        });
    }

    /**
     * Public read accessor for the partial / composer / tests.
     *
     * @return array<int, array{quote: string, attribution: string, rating?: int}>
     */
    public static function all(): array
    {
        return self::TESTIMONIALS;
    }

    /**
     * Full reviews / testimonials page — lists every consented testimonial
     * plus a CTA to /apply.
     */
    public function index(): View
    {
        return view('public.reviews', [
            'testimonials' => self::TESTIMONIALS,
        ]);
    }
}
