<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('complaints', function (Blueprint $table) {
            // Add service_name if it doesn't exist
            if (!Schema::hasColumn('complaints', 'service_name')) {
                $table->string('service_name')->nullable()->after('service_id');
            }
            
            // Add category_name if it doesn't exist
            if (!Schema::hasColumn('complaints', 'category_name')) {
                $table->string('category_name')->nullable()->after('category_id');
            }
        });
    }

    public function down()
    {
        Schema::table('complaints', function (Blueprint $table) {
            if (Schema::hasColumn('complaints', 'service_name')) {
                $table->dropColumn('service_name');
            }
            
            if (Schema::hasColumn('complaints', 'category_name')) {
                $table->dropColumn('category_name');
            }
        });
    }
};