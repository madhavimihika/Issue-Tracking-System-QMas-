<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            // record the user location hierarchy when the complaint was filed
            if (!Schema::hasColumn('complaints', 'dpmg_id')) {
                $table->unsignedBigInteger('dpmg_id')->nullable()->after('branch_id');
            }
            if (!Schema::hasColumn('complaints', 'division_id')) {
                $table->unsignedBigInteger('division_id')->nullable()->after('dpmg_id');
            }
            if (!Schema::hasColumn('complaints', 'location_id')) {
                $table->unsignedBigInteger('location_id')->nullable()->after('division_id');
            }

            // foreign keys commented out in case tables are missing in some installations
            // $table->foreign('dpmg_id')->references('id')->on('dpmgs');
            // $table->foreign('division_id')->references('id')->on('divsuprtnds');
            // $table->foreign('location_id')->references('location_id')->on('locations');
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            // $table->dropForeign(['dpmg_id']);
            // $table->dropForeign(['division_id']);
            // $table->dropForeign(['location_id']);
            $table->dropColumn(['dpmg_id', 'division_id', 'location_id']);
        });
    }
};
