<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sla_tracking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complaint_id')->constrained('complaints')->onDelete('cascade');
            $table->integer('target_hours'); // From category SLA
            $table->timestamp('deadline');
            $table->boolean('is_breached')->default(false);
            $table->timestamp('breached_at')->nullable();
            $table->integer('breach_duration_minutes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sla_tracking');
    }
};