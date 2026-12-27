<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\SupplyNodeType;
use App\Models\Destination;
use App\Models\SupplyNode;
use App\Support\SchengenCentres;
use Illuminate\Database\Seeder;

/**
 * Seed the bookable UK application centres per Schengen country, one row PER CITY where that
 * country's operator runs a centre, so the nearest-centre booking logic
 * (SlotService::holdForOrder) and the public finder have real geographic choices.
 *
 * Keys: the London centre keeps the canonical `schengen-centre-{slug}` key (so existing links /
 * the portal-operator seeder still match); other cities are `schengen-centre-{slug}-{city}`.
 * Re-run safe (updateOrCreate). Creates NO availability rows — the board stays honest-empty until
 * ops set real data. Coordinates are city-centre approximations; ops refine the exact centre
 * address. Operator + booking URL are stamped separately by SchengenPortalSeeder.
 */
class SchengenCentreSeeder extends Seeder
{
    /** city key => [display, lat, lng, postcode] (city-centre approximations) */
    private const CITIES = [
        'london'     => ['London', 51.5074, -0.1278, 'WC2N 5DU'],
        'manchester' => ['Manchester', 53.4808, -2.2426, 'M3 3HF'],
        'edinburgh'  => ['Edinburgh', 55.9533, -3.1883, 'EH3 9DR'],
        'birmingham' => ['Birmingham', 52.4862, -1.8904, 'B1 1AA'],
        'cardiff'    => ['Cardiff', 51.4816, -3.1791, 'CF10 1EP'],
    ];

    /** Country slug => city keys with a centre. Anything not listed uses DEFAULT_CITIES. */
    private const PER_COUNTRY = [
        'belgium'     => ['london', 'edinburgh'],
        // BLS runs three UK centres, not two. Spain's consular division (Real Decreto,
        // 5 Apr 2019) gives Edinburgh all of Scotland, Northern Ireland, Cumbria, Durham,
        // Northumberland, Tyne & Wear and Tees Valley, and the division is strict: an
        // applicant cannot lodge outside their own jurisdiction. Without this node a
        // Scottish applicant has no centre to be matched to and ops has no row to record
        // Edinburgh availability against. Centre: 6 Dock Place, Suite 1A, EH6 6LU.
        'spain'       => ['london', 'manchester', 'edinburgh'],
        'netherlands' => ['london', 'manchester', 'edinburgh', 'birmingham'],
        'lithuania'   => ['london', 'manchester', 'edinburgh', 'cardiff'],
        // Embassy-direct: a single consular office (London) — no operator centre network.
        'luxembourg'  => ['london'],
        'poland'      => ['london'],
// Two consulates process Romanian visas, not one. This stays as the fallback for the
        // day the hub page is removed; with the page in place the CENTRES list wins anyway.
        'romania'     => ['london', 'manchester'],
        // Dual operator: VFS and BLS each run London and Edinburgh. Fallback only; with the
        // hub page in place the CENTRES list wins and supplies all four.
        'slovakia'    => ['london', 'edinburgh'],
    ];

    /** Default UK centre cities for the major operators (VFS / TLScontact / GVCW). */
    private const DEFAULT_CITIES = ['london', 'manchester', 'edinburgh'];

    public function run(): void
    {
        $destinations = Destination::where('visa_type', 'Schengen')->get();
        $nodes = 0;

        foreach ($destinations as $destination) {
            // Real per-centre detail where a hub page has established it.
            //
            // This used to be keyed by strtolower(city), which quietly assumed one centre per
            // city per country. Slovakia broke that: VFS and BLS BOTH run a centre in London
            // and both in Edinburgh, so two rows share a city name. Under the old keying the
            // second row silently overwrote the first and a real centre vanished with no
            // error at all. Two optional fields now separate the three jobs the city name was
            // doing at once:
            //
            //   'city'  the label a visitor reads, which may be "London (VFS)"
            //   'geo'   which CITIES row supplies lat/lng and the fallback postcode
            //   'key'   the node_key suffix, so two centres in one city stay distinct
            //
            // Both default from the city name, so every single-operator country is unchanged.
            //
            // Rows flagged node=false are display-only and skipped here. Poland's page lists
            // the two places applicants wrongly turn up at, the chancery at Portland Place
            // and the honorary consulates, as warning cards in the same grid, because being
            // told where NOT to go is the most useful thing on that page. They are not
            // application centres and must never become bookable SupplyNodes.
            $rows = [];
            foreach (SchengenCentres::centres($destination->slug) as $c) {
                if (($c['node'] ?? true) === false) {
                    continue;
                }
                $geo = $c['geo'] ?? strtolower($c['city']);
                $rows[] = ['geo' => $geo, 'suffix' => $c['key'] ?? $geo, 'centre' => $c];
            }

            // Countries with a hub page define their own centre list, and that list is what
            // the page shows visitors, so it wins. PER_COUNTRY stays as the override for
            // countries researched but not yet built; DEFAULT_CITIES catches the rest.
            if ($rows === []) {
                foreach (self::PER_COUNTRY[$destination->slug] ?? self::DEFAULT_CITIES as $cityKey) {
                    $rows[] = ['geo' => $cityKey, 'suffix' => $cityKey, 'centre' => null];
                }
            }

            foreach ($rows as $row) {
                [$city, $lat, $lng, $postcode] = self::CITIES[$row['geo']];

                // The researched label wins over the CITIES display name, so a dual-operator
                // country can say which operator a centre belongs to.
                $city = $row['centre']['city'] ?? $city;

                // Prefer the researched street address and real postcode over the city-centre
                // approximation. The approximation stays as the fallback, and lat/lng are left
                // alone either way: those are still city-centre points, not geocoded centres,
                // so SlotService's nearest-centre ranking is approximate by design.
                $address = $row['centre']['address'] ?? null;
                $postcode = $row['centre']['postcode'] ?? $postcode;

                // London keeps the canonical key; other cities are suffixed. A country with
                // two London centres gives exactly one of them an explicit 'key', so the other
                // keeps the canonical node and no existing row is orphaned.
                $nodeKey = $row['suffix'] === 'london'
                    ? 'schengen-centre-'.$destination->slug
                    : 'schengen-centre-'.$destination->slug.'-'.$row['suffix'];

                $node = SupplyNode::updateOrCreate(
                    ['node_key' => $nodeKey],
                    [
                        'type' => SupplyNodeType::Centre,
                        'we_book_here' => true,
                        'is_global' => false,
                        // EN DASH (–) between country name and city, not a hyphen.
                        'name' => $destination->name.' visa application centre – '.$city,
                        'address' => $address,
                        'postcode' => $postcode,
                        'lat' => $lat,
                        'lng' => $lng,
                    ]
                );

                $node->destinations()->syncWithoutDetaching([$destination->id]);
                $nodes++;
            }
        }

        $this->command?->info("SchengenCentreSeeder: seeded {$nodes} application-centre nodes across ".$destinations->count().' countries.');
    }
}
