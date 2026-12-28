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
 *
 * It also RETIRES. For a long time this seeder only ever created and updated, so a country that
 * lost a centre kept a bookable node for it forever and SlotService::holdForOrder would happily
 * match an applicant to it. Each run now sets we_book_here = false on any `schengen-centre-{slug}`
 * node that is not in the country's current list. Not a delete: the flag is what the routing
 * reads, it is reversible, and the destination pivot is left intact so a centre can come back.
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
        // Three, not two. Belgium uses all three TLScontact centres with free choice; the
        // old two-city list predated checking and cost Manchester applicants a node.
        'belgium'     => ['london', 'manchester', 'edinburgh'],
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
        // Sweden has never run a Manchester centre. Without this row it fell to
        // DEFAULT_CITIES and the seeder created one every run, so ops could be told to send
        // a Sweden applicant to a counter that does not serve them. The operator note has
        // said "London + Edinburgh" the whole time; only this list disagreed.
        'sweden'      => ['london', 'edinburgh'],
    ];

    /** Default UK centre cities for the major operators (VFS / TLScontact / GVCW). */
    private const DEFAULT_CITIES = ['london', 'manchester', 'edinburgh'];

    public function run(): void
    {
        $destinations = Destination::where('visa_type', 'Schengen')->get();
        $nodes = 0;
        $standDowns = 0;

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

            $liveKeys = [];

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
                $liveKeys[] = $nodeKey;
                $nodes++;
            }

            // Stand down any centre this country no longer has.
            //
            // The seeder only ever created and updated, never retired, so a country that lost
            // a centre kept a bookable node pointing at it forever. Two real cases: Norway
            // gained a CENTRES list that excludes Manchester, leaving the Manchester node
            // created by earlier default runs stranded, and Sweden was taking DEFAULT_CITIES
            // and having a Manchester node minted every single run despite never having one.
            // Both were live in SlotService::holdForOrder, which filters on we_book_here and
            // the destination pivot, so ops could be told to send an applicant to a counter
            // that would turn them away.
            //
            // we_book_here = false rather than delete: it is the flag the routing actually
            // reads, it is reversible, and it keeps any history hanging off the row. The
            // pivot is left alone deliberately, so the link survives if a centre returns.
            //
            // Never run the stand-down with an empty live list: whereNotIn([]) matches
            // everything and would retire the whole country. It cannot currently happen,
            // because an empty CENTRES list falls back to PER_COUNTRY or DEFAULT_CITIES, but
            // the cost of being wrong here is a country with no bookable centre at all.
            if ($liveKeys === []) {
                continue;
            }

            $retired = SupplyNode::query()
                ->where('type', SupplyNodeType::Centre)
                ->where('we_book_here', true)
                ->where(function ($q) use ($destination) {
                    $q->where('node_key', 'schengen-centre-'.$destination->slug)
                        ->orWhere('node_key', 'like', 'schengen-centre-'.$destination->slug.'-%');
                })
                ->whereNotIn('node_key', $liveKeys)
                ->update(['we_book_here' => false]);

            $standDowns += $retired;
        }

        // Both numbers on the one line that is known to print. The stand-down count started
        // as a separate conditional warn() and did not appear on the run that retired Norway's
        // and Sweden's Manchester nodes, which had to be confirmed against the database
        // instead. A silent retirement is the one thing this feature must never be.
        $this->command?->info(
            "SchengenCentreSeeder: seeded {$nodes} application-centre nodes across "
            .$destinations->count()." countries, stood down {$standDowns}."
        );
    }
}
