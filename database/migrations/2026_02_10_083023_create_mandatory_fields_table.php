<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mandatory_fields')) {
            Schema::create('mandatory_fields', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
                $table->string('field_name');
                $table->string('field_label');
                $table->string('field_type')->default('text');
                $table->string('placeholder')->nullable();
                $table->boolean('is_required')->default(true);
                $table->integer('order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mandatory_fields');
    }
};