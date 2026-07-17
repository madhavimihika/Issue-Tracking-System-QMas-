<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            if (!Schema::hasColumn('complaints', 'service')) {
                $table->string('service')->nullable()->after('category_id');
            }
            if (!Schema::hasColumn('complaints', 'category')) {
                $table->string('category')->nullable()->after('service');
            }
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn(['service', 'category']);
        });
    }
};
