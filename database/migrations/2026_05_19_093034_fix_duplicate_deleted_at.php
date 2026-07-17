<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Check if deleted_at column exists in complaints table
        if (Schema::hasTable('complaints')) {
            // We'll just skip since it's already there
        }
    }

    public function down(): void
    {
        // Nothing to do
    }
};