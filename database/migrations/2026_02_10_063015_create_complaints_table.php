<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('complaint_id')->unique();
            
            // Relationships
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('branch_id')->constrained('branch')->onDelete('cascade');
            
            // Complaint details
            $table->string('title')->nullable();
            $table->text('description');
            $table->text('additional_info')->nullable();
            
            // Status
            $table->enum('status', [
                'draft', 'submitted', 'under_review', 'in_progress', 
                'resolved', 'closed', 'reopened', 'cancelled'
            ])->default('draft');
            
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');
            
            // Dates
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('estimated_resolution_date')->nullable();
            
            // Confirmation
            $table->boolean('is_confirmed')->default(false);
            $table->timestamp('confirmed_at')->nullable();
            
            // Refund info
            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->enum('refund_status', ['pending', 'approved', 'rejected', 'processed'])->nullable();
            
            // Assignment
            $table->foreignId('assigned_to')->nullable()->constrained('users');
            $table->text('resolution_notes')->nullable();
            
            // JSON fields
            $table->json('mandatory_fields_data')->nullable(); // Store field values as JSON
            $table->json('attachments')->nullable(); // Store attachment paths
            
            // Soft deletes & timestamps
            $table->softDeletes();
            $table->timestamps();
            
            // Indexes
            $table->index('complaint_id');
            $table->index('status');
            $table->index('priority');
            $table->index('submitted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};