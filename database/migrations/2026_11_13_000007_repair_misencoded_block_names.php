<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * A dump imported with the wrong connection charset stores "·" as "??" and "–" as "???".
 * This repairs the affected text columns in place. It is idempotent, and does nothing on a clean database.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('units')->where('tower_or_block', 'like', '% ?? %')->update([
            'tower_or_block' => DB::raw("REPLACE(tower_or_block, ' ?? ', ' · ')"),
        ]);
        DB::table('projects')->where('description', 'like', '% ??? %')->update([
            'description' => DB::raw("REPLACE(description, ' ??? ', ' – ')"),
        ]);
    }

    public function down(): void
    {
        // Data repair only; nothing to undo.
    }
};
