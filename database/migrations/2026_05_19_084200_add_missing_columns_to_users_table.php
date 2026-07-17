<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add first_name column if it doesn't exist
            if (!Schema::hasColumn('users', 'first_name')) {
                $table->string('first_name')->nullable()->after('id');
            }
            
            // Add last_name column if it doesn't exist
            if (!Schema::hasColumn('users', 'last_name')) {
                $table->string('last_name')->nullable()->after('first_name');
            }
            
            // Add nic column if it doesn't exist
            if (!Schema::hasColumn('users', 'nic')) {
                $table->string('nic')->unique()->nullable()->after('email');
            }
            
            // Add role column if it doesn't exist
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('branch_staff')->after('password');
            }
            
            // Add dpmg_id column if it doesn't exist
            if (!Schema::hasColumn('users', 'dpmg_id')) {
                $table->unsignedBigInteger('dpmg_id')->nullable()->after('role');
            }
            
            // Add division_id column if it doesn't exist
            if (!Schema::hasColumn('users', 'division_id')) {
                $table->unsignedBigInteger('division_id')->nullable()->after('dpmg_id');
            }
            
            // Add location_id column if it doesn't exist
            if (!Schema::hasColumn('users', 'location_id')) {
                $table->unsignedBigInteger('location_id')->nullable()->after('division_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = ['first_name', 'last_name', 'nic', 'role', 'dpmg_id', 'division_id', 'location_id'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};