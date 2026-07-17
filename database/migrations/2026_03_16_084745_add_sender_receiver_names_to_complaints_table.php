<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            // SENDER ID FIELDS (MISSING FROM YOUR CURRENT MIGRATION)
            $table->unsignedBigInteger('sender_dpmg_id')->nullable()->after('location_id');
            $table->unsignedBigInteger('sender_division_id')->nullable()->after('sender_dpmg_id');
            $table->unsignedBigInteger('sender_location_id')->nullable()->after('sender_division_id');
            
            // SENDER NAME FIELDS (YOU HAVE THESE)
            $table->string('sender_dpmg_name')->nullable()->after('sender_location_id');
            $table->string('sender_division_name')->nullable()->after('sender_dpmg_name');
            $table->string('sender_location_name')->nullable()->after('sender_division_name');
            
            // RECEIVER ID FIELDS (MISSING)
            $table->unsignedBigInteger('receiver_dpmg_id')->nullable()->after('sender_location_name');
            $table->unsignedBigInteger('receiver_division_id')->nullable()->after('receiver_dpmg_id');
            $table->unsignedBigInteger('receiver_location_id')->nullable()->after('receiver_division_id');
            
            // RECEIVER NAME FIELDS (YOU HAVE THESE)
            $table->string('receiver_dpmg_name')->nullable()->after('receiver_location_id');
            $table->string('receiver_division_name')->nullable()->after('receiver_dpmg_name');
            $table->string('receiver_location_name')->nullable()->after('receiver_division_name');
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn([
                'sender_dpmg_id',
                'sender_division_id',
                'sender_location_id',
                'sender_dpmg_name',
                'sender_division_name',
                'sender_location_name',
                'receiver_dpmg_id',
                'receiver_division_id',
                'receiver_location_id',
                'receiver_dpmg_name',
                'receiver_division_name',
                'receiver_location_name'
            ]);
        });
    }
};