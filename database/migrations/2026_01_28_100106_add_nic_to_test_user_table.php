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
        Schema::table('test_user', function (Blueprint $table) {
            // Add nic column if it doesn't exist
            if (!Schema::hasColumn('test_user', 'nic')) {
                $table->string('nic')->unique()->after('email');
            }
            
            // Add phone column if it doesn't exist
            if (!Schema::hasColumn('test_user', 'phone')) {
                $table->string('phone')->nullable()->after('nic');
            }
            
            // Add first_name and last_name if needed
            if (!Schema::hasColumn('test_user', 'first_name')) {
                $table->string('first_name')->after('id');
            }
            
            if (!Schema::hasColumn('test_user', 'last_name')) {
                $table->string('last_name')->after('first_name');
            }
        });
    }


   public function down()
    {
        Schema::table('test_user', function (Blueprint $table) {
            // Remove columns if needed
            $table->dropColumn(['nic', 'phone', 'first_name', 'last_name']);
        });
    }
};