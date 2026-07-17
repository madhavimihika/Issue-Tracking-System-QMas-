<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->unsignedBigInteger('sender_dpmg_id')->nullable()->after('location_id');
            $table->unsignedBigInteger('sender_division_id')->nullable()->after('sender_dpmg_id');
            $table->unsignedBigInteger('sender_location_id')->nullable()->after('sender_division_id');

            $table->unsignedBigInteger('receiver_dpmg_id')->nullable()->after('sender_location_name');
            $table->unsignedBigInteger('receiver_division_id')->nullable()->after('receiver_dpmg_id');
            $table->unsignedBigInteger('receiver_location_id')->nullable()->after('receiver_division_id');
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn([
                'sender_dpmg_id',
                'sender_division_id',
                'sender_location_id',
                'receiver_dpmg_id',
                'receiver_division_id',
                'receiver_location_id',
            ]);
        });
    }
};
