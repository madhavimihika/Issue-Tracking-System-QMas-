<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('escalations') && !Schema::hasColumn('escalations', 'deleted_at')) {
            Schema::table('escalations', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('escalations') && Schema::hasColumn('escalations', 'deleted_at')) {
            Schema::table('escalations', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
