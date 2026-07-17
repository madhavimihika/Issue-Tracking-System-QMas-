<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            if (Schema::hasColumn('complaints', 'branch_id')) {
                // attempt to drop any foreign key pointing to branch_id
                try {
                    $table->dropForeign(['branch_id']);
                } catch (\Exception $e) {
                    // ignore if foreign key does not exist
                }
                $table->dropColumn('branch_id');
            }
            if (Schema::hasColumn('complaints', 'branch_code')) {
                $table->dropColumn('branch_code');
            }
            if (Schema::hasColumn('complaints', 'branch_name')) {
                $table->dropColumn('branch_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            if (!Schema::hasColumn('complaints', 'branch_id')) {
                $table->unsignedBigInteger('branch_id')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('complaints', 'branch_code')) {
                $table->string('branch_code')->nullable()->after('branch_id');
            }
            if (!Schema::hasColumn('complaints', 'branch_name')) {
                $table->string('branch_name')->nullable()->after('branch_code');
            }
        });
    }
};
