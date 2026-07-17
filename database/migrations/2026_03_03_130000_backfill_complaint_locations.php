<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // backfill existing complaint rows with the user's current location information
        if (Schema::hasTable('complaints') && Schema::hasTable('users')) {
            DB::statement(<<<'SQL'
UPDATE complaints c
JOIN users u ON u.id = c.user_id
LEFT JOIN divisions d ON d.id = u.division_id
SET c.dpmg_id = u.dpmg_id,
    c.division_id = CASE WHEN d.id IS NOT NULL THEN u.division_id ELSE NULL END,
    c.location_id = u.location_id
WHERE c.dpmg_id IS NULL
  AND c.division_id IS NULL
  AND c.location_id IS NULL;
SQL
            );
        }
    }

    public function down(): void
    {
        // do nothing - we don't want to erase existing data during rollbacks
    }
};
