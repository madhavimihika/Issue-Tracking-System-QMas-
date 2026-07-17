<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            // Modify the status enum to include 'escalated'
            $table->enum('status', [
                'draft', 
                'submitted', 
                'under_review', 
                'in_progress', 
                'resolved', 
                'closed', 
                'reopened', 
                'cancelled',
                'escalated'  // NEW VALUE
            ])->change();
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            // Revert the status enum to original values (without 'escalated')
            $table->enum('status', [
                'draft', 
                'submitted', 
                'under_review', 
                'in_progress', 
                'resolved', 
                'closed', 
                'reopened', 
                'cancelled'
            ])->change();
        });
    }
};
