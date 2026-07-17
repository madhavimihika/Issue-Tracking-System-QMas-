<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('dpmg_id')->nullable()->after('role');
            $table->unsignedBigInteger('division_id')->nullable()->after('dpmg_id');
            $table->unsignedBigInteger('location_id')->nullable()->after('division_id');

            // optionally add foreign keys if you wish:
            // $table->foreign('dpmg_id')->references('id')->on('dpmgs');
            // $table->foreign('division_id')->references('id')->on('divsuprtnds');
            // $table->foreign('location_id')->references('location_id')->on('locations');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // drop foreign keys first if added
            // $table->dropForeign(['dpmg_id']);
            // $table->dropForeign(['division_id']);
            // $table->dropForeign(['location_id']);

            $table->dropColumn(['dpmg_id', 'division_id', 'location_id']);
        });
    }
};