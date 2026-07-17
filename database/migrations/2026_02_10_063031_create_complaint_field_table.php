<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaint_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complaint_id')->constrained('complaints')->onDelete('cascade');
            $table->foreignId('mandatory_field_id')->constrained('mandatory_fields')->onDelete('cascade');
            $table->text('field_value');
            $table->timestamps();
            
            $table->unique(['complaint_id', 'mandatory_field_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaint_fields');
    }
};