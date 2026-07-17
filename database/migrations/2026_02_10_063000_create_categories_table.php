<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
                $table->string('category_name');
                $table->string('slug')->unique();
                $table->integer('sla_hours')->default(48);
                $table->boolean('require_refund')->default(false);
                $table->timestamps();
            });
        }
        
        if (Schema::hasTable('caategories')) {
            Schema::dropIfExists('caategories');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('categories')) {
            $count = DB::table('categories')->count();
            if ($count === 0) {
                Schema::dropIfExists('categories');
            }
        }
    }
};