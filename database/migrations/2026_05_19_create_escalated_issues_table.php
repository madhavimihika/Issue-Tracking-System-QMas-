<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('escalated_issues', function (Blueprint $table) {
            $table->id();
            $table->string('escalation_id')->unique();
            
            // Reference to the original complaint
            $table->foreignId('complaint_id')->constrained('complaints')->onDelete('cascade');
            
            // Escalation details
            $table->timestamp('escalated_at');
            $table->foreignId('escalated_by')->constrained('users')->onDelete('cascade');
            $table->text('escalation_reason')->nullable();
            
            // Current escalation level/tracking
            $table->string('escalated_to')->nullable(); // Department/Division/RAO name
            $table->foreignId('escalated_to_user_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Resolution tracking
            $table->enum('resolution_status', ['in_progress', 'resolved', 'pending', 'on_hold'])->default('pending');
            
            // Resolution details
            $table->text('resolution_notes')->nullable();
            $table->timestamp('resolution_date')->nullable();
            $table->decimal('resolution_amount', 10, 2)->nullable(); // For refund or compensation
            
            // Progress tracking
            $table->integer('progress_percentage')->default(0)->comment('0-100%');
            $table->text('progress_updates')->nullable(); // JSON field for multiple updates
            
            // Additional info
            $table->json('escalation_history')->nullable(); // Track escalation steps
            $table->json('attachments')->nullable(); // Additional files related to escalation
            
            // Priority in escalation queue
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('high');
            
            // Soft deletes & timestamps
            $table->softDeletes();
            $table->timestamps();
            
            // Indexes for quick lookup
            $table->index('escalation_id');
            $table->index('complaint_id');
            $table->index('resolution_status');
            $table->index('escalated_at');
            $table->index('escalated_by');
            $table->fullText(['escalation_reason', 'resolution_notes']); // For search
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('escalated_issues');
    }
};
