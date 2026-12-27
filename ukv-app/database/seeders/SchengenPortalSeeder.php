<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\SupplyNode;
use App\Support\SchengenCentres;
use Illuminate\Database\Seeder;

/**
 * Real appointment-portal map for Schengen application centres (UK applicants, 2026).
 *
 * Stamps each schengen-centre-* SupplyNode with the genuine operator + applicant-facing booking
 * URL so ops know WHERE to check live availability (the app holds no own Schengen inventory —
 * appointments are booked on these external portals). Researched against official embassy/operator
 * sources; all rows high-confidence but the live booking link should be re-confirmed periodically
 * (operators change — e.g. Switzerland moved TLScontact -> VFS in Jul 2025).
 *
 * Idempotent: matches on node_key, updates contact (URL) + notes (operator + note). Safe to re-run.
 */
class SchengenPortalSeeder extends Seeder
{
    // The map itself now lives in App\Support\SchengenCentres so the appointment hub
    // pages can read the same rows this seeder writes. It used to be a private const
    // here, which is why the pages ended up with their own hardcoded copies.
    private const MAP = SchengenCentres::OPERATORS;

    public function run(): void
    {
        $updated = 0;
        foreach (self::MAP as $slug => [$operator, $url, $note]) {
            // Match the country's London node AND any city variants (schengen-centre-{slug}[-city]).
            //
            // Grouped, and we_book_here is checked, for two separate reasons. The grouping is
            // required the moment any other condition joins this query: bare where()->orWhere()
            // would bind as "key = X OR (key LIKE Y AND ...)" and silently stamp retired rows.
            // The flag itself is the point: SchengenCentreSeeder now stands down centres a
            // country no longer uses, and stamping those with a fresh operator and booking URL
            // is exactly what made Norway's stranded Manchester node look maintained for days.
            $nodes = SupplyNode::query()
                ->where('we_book_here', true)
                ->where(function ($q) use ($slug) {
                    $q->where('node_key', 'schengen-centre-'.$slug)
                        ->orWhere('node_key', 'like', 'schengen-centre-'.$slug.'-%');
                })
                ->get();
            foreach ($nodes as $node) {
                $node->contact = $url;
                $node->notes = 'Operator: '.$operator.' | '.$note;
                $node->save();
                $updated++;
            }
        }

        $this->command?->info("SchengenPortalSeeder: stamped {$updated} centre(s) with operator + booking URL.");
    }
}
