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
        Schema::table('complaints', function (Blueprint $table) {
            // Add ticket_id for division dashboard
            $table->string('ticket_id')->nullable()->after('complaint_id');
            
            // Add division-related fields
            $table->string('assigned_to')->nullable()->after('status');
            $table->date('assigned_date')->nullable()->after('assigned_to');
            $table->string('current_division')->nullable()->after('assigned_date');
            $table->timestamp('last_updated')->nullable()->after('current_division');
            $table->text('resolution_notes')->nullable()->after('last_updated');
            $table->json('escalation_history')->nullable()->after('resolution_notes');
            $table->string('escalated_from')->nullable()->after('escalation_history');
            $table->timestamp('escalated_at')->nullable()->after('escalated_from');
            $table->string('branch_name')->nullable()->after('branch_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn([
                'ticket_id',
                'assigned_to',
                'assigned_date',
                'current_division',
                'last_updated',
                'resolution_notes',
                'escalation_history',
                'escalated_from',
                'escalated_at',
                'branch_name'
            ]);
        });
    }
};