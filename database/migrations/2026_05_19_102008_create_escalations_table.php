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
                $table->foreignId('complaint_id')->constrained('complaints')->onDelete('cascade');
                $table->string('ticket_id');
                $table->string('complaint_id_number');
                
                $table->foreignId('escalated_by_user_id')->constrained('users');
                $table->string('escalated_by_name');
                $table->string('escalated_from_type');
                $table->string('escalated_from_name');
                $table->string('escalated_to_type');
                $table->string('escalated_to_name');
                $table->text('reason');
                
                $table->enum('status', ['pending', 'acknowledged', 'resolved'])->default('pending');
                $table->timestamp('acknowledged_at')->nullable();
                $table->foreignId('acknowledged_by')->nullable()->constrained('users');
                $table->timestamp('resolved_at')->nullable();
                $table->text('resolution_notes')->nullable();
                
                $table->timestamps();
                
                $table->index('complaint_id');
                $table->index('ticket_id');
                $table->index('status');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('escalations');
    }
};