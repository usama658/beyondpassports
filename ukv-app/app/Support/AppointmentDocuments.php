<?php

declare(strict_types=1);

namespace App\Support;

/**
 * The Schengen document checklist shown in Section 3 of every appointment hub page.
 *
 * Two problems put this here rather than in the views.
 *
 * It was duplicated. The same nine items were pasted byte-for-byte into all fifteen hub
 * Blade files, so correcting one line meant editing fifteen files and hoping none drifted.
 * That is exactly what happened with the UK status item: every page carried BRP-era wording
 * long after BRP cards stopped being proof, and fixing it was a fifteen-file commit.
 *
 * It was invisible. The list was a JavaScript array rendered into an empty div by innerHTML,
 * so none of this text appeared in the served HTML at all. Same fault the step walkthrough
 * had, and the same fix: the markup is rendered server side from here, and the array is still
 * handed to the page's JavaScript for the interactive deck, from this one definition.
 *
 * Every country shows the identical list. Country-specific document rules live in that
 * country's own FAQ answers, not here, because they genuinely differ and this genuinely
 * does not. If a country ever needs its own item, add a per-slug override rather than
 * forking this list.
 *
 * @see \App\Support\SchengenCentres for the same single-source treatment of centre data.
 */
final class AppointmentDocuments
{
    /** Category order, which drives the progress rows above the deck. */
    public const CATEGORIES = ['Identity', 'Logistics', 'Funding'];

    /**
     * img is a path relative to the shared appointments asset directory; the caller prefixes
     * it, so the asset root stays a view concern. pos is an optional object-position for
     * photographs whose subject is off-centre. sample defaults to true and marks the card
     * with a "Real sample" badge; set it false where the picture illustrates the item
     * without being an example of what to bring.
     *
     * @var list<array{cat:string,st:string,sd:string,img:string,alt:string,pos?:string,sample?:bool}>
     */
    public const ITEMS = [
        ['cat' => 'Identity', 'st' => 'Visa application form',
            'sd' => 'Completed Schengen short-stay (Type C) visa application form.',
            'img' => 'docimgs/doc1.jpg', 'alt' => 'Completed Schengen visa application form'],
        ['cat' => 'Identity', 'st' => 'Passport',
            'sd' => 'Valid for at least 3 months beyond departure, issued within the last 10 years, with 2 blank pages.',
            'img' => 'docimgs/doc2.jpg', 'alt' => 'UK passport open to a blank visa page'],
        ['cat' => 'Identity', 'st' => 'Passport-style photos',
            'sd' => 'Two recent photos to Schengen specification.',
            'img' => 'docimgs/doc3.jpg', 'alt' => 'Two passport-style photos to Schengen specification'],
        // BRP cards stopped being issued at the end of 2024 and are no longer proof on their
        // own. The wording was corrected first, because it is the part that misleads.
        //
        // The illustration still has not been: doc4.jpg is a photograph of someone holding a
        // physical biometric residence card, which is precisely the document the text now
        // says you do not use. Until it is replaced this is the one item carrying
        // sample => false, so the card is not stamped "Real sample" while showing the wrong
        // thing. What it wants is a redacted screenshot of the gov.uk view-and-prove page,
        // which cannot be sourced from stock and has to come from a real account.
        ['cat' => 'Identity', 'st' => 'UK residence / immigration status',
            'sd' => 'Proof of your UK status, for non-British passport holders. This is now usually a share code generated from your UKVI account rather than the card itself, and codes expire, so create yours close to the appointment.',
            'img' => 'docimgs/doc4.jpg', 'alt' => 'UK residence or immigration status document',
            'sample' => false],
        ['cat' => 'Logistics', 'st' => 'Travel insurance',
            'sd' => 'Medical cover for the whole Schengen Area, minimum EUR 30,000.',
            'img' => 'docimgs/doc5.jpg', 'alt' => 'Travel insurance policy covering the Schengen area',
            'pos' => '64% center'],
        ['cat' => 'Logistics', 'st' => 'Accommodation & travel booking',
            'sd' => 'Proof of accommodation and round-trip travel for the whole stay.',
            'img' => 'docimgs/doc6.jpg', 'alt' => 'Accommodation booking and round-trip travel confirmation',
            'pos' => '87% center'],
        ['cat' => 'Logistics', 'st' => 'Cover letter',
            'sd' => "A short letter explaining your trip's purpose, dates, and that you'll return to the UK. We help draft this.",
            'img' => 'docimgs/doc7.jpg', 'alt' => "Cover letter explaining the trip's purpose and dates"],
        ['cat' => 'Logistics', 'st' => 'Appointment confirmation',
            'sd' => 'Confirmation of your biometrics appointment at the application centre. We book this for you.',
            'img' => 'docimgs/doc8.jpg', 'alt' => 'Biometrics appointment confirmation at the visa centre',
            'pos' => '5% center'],
        ['cat' => 'Funding', 'st' => 'Evidence of sufficient funds',
            'sd' => 'Recent bank statements showing you can cover the trip.',
            'img' => 'docimgs/doc9.jpg', 'alt' => 'Bank statements showing sufficient travel funds'],
    ];

    /**
     * The list with image paths resolved against the shared asset directory, which is the
     * shape both the server-rendered cards and the page's JavaScript consume.
     *
     * @return list<array{cat:string,st:string,sd:string,img:string,alt:string,pos?:string}>
     */
    public static function items(string $assetBase): array
    {
        return array_map(
            static fn (array $d): array => ['img' => $assetBase.$d['img']] + $d,
            self::ITEMS
        );
    }
}
