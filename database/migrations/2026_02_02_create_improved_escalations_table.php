<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('escalations')) {
            Schema::create('escalations', function (Blueprint $table) {
                $table->id();
                
                // Link to original complaint
                $table->foreignId('complaint_id')->constrained('complaints')->onDelete('cascade');
                $table->string('ticket_id');
                $table->string('complaint_id_number');
                
                // Original issue snapshot (for audit trail)
                $table->string('original_title');
                $table->longText('original_description');
                $table->string('original_category');
                $table->string('original_service')->nullable();
                $table->string('original_priority');
                $table->string('original_status');
                $table->timestamp('original_submitted_at');
                
                // Escalation details
                $table->integer('escalation_level')->default(1);
                $table->foreignId('escalated_by_user_id')->constrained('users');
                $table->string('escalated_by_name');
                $table->string('escalated_from_type'); // e.g., "Department", "Division"
                $table->string('escalated_from_name');
                $table->string('escalated_to_type');
                $table->string('escalated_to_name');
                $table->foreignId('escalated_to_user_id')->nullable()->constrained('users');
                
                // Escalation reasoning
                $table->text('escalation_reason');
                $table->longText('issue_summary'); // Detailed summary of the issue
                $table->string('impact_level')->default('medium'); // low, medium, high, critical
                
                // Status tracking
                $table->enum('status', ['pending', 'acknowledged', 'in_progress', 'resolved', 'rejected'])->default('pending');
                $table->timestamp('acknowledged_at')->nullable();
                $table->foreignId('acknowledged_by')->nullable()->constrained('users');
                $table->text('acknowledgment_notes')->nullable();
                
                // Progress tracking
                $table->unsignedTinyInteger('progress_percentage')->default(0);
                $table->longText('progress_updates')->nullable(); // JSON or text updates
                
                // Resolution
                $table->timestamp('resolved_at')->nullable();
                $table->longText('resolution_notes')->nullable(); // Detailed resolution steps
                $table->text('resolution_summary')->nullable(); // Brief summary for user
                $table->string('resolution_status')->nullable(); // e.g., "resolved", "partial", "deferred"
                
                // Additional tracking
                $table->timestamp('response_deadline')->nullable();
                $table->boolean('reminder_sent')->default(false);
                $table->text('rejection_reason')->nullable();
                $table->longText('escalation_history')->nullable(); // JSON trail of all actions
                $table->json('attachments')->nullable();
                
                $table->timestamps();
                $table->softDeletes();
                
                // Indexes for better query performance
                $table->index('complaint_id');
                $table->index('ticket_id');
                $table->index('status');
                $table->index('escalation_level');
                $table->index('created_at');
                $table->index('escalated_by_user_id');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('escalations');
    }
};
