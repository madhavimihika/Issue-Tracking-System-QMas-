// database/migrations/xxxx_xx_xx_add_missing_columns_to_complaints_table.php

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('complaints', function (Blueprint $table) {
            
            // These are the columns your controller is trying to use
            // but might be missing from your table
            
            // Sender information (used in store method)
            if (!Schema::hasColumn('complaints', 'sender_dpmg_name')) {
                $table->string('sender_dpmg_name')->nullable()->after('user_id');
            }
            
            if (!Schema::hasColumn('complaints', 'sender_division_name')) {
                $table->string('sender_division_name')->nullable()->after('sender_dpmg_name');
            }
            
            if (!Schema::hasColumn('complaints', 'sender_location_name')) {
                $table->string('sender_location_name')->nullable()->after('sender_division_name');
            }
            
            // Receiver information (used in store method)
            if (!Schema::hasColumn('complaints', 'receiver_dpmg_name')) {
                $table->string('receiver_dpmg_name')->nullable()->after('sender_location_name');
            }
            
            if (!Schema::hasColumn('complaints', 'receiver_division_name')) {
                $table->string('receiver_division_name')->nullable()->after('receiver_dpmg_name');
            }
            
            // current_division is used in your controller
            if (!Schema::hasColumn('complaints', 'current_division')) {
                $table->string('current_division')->nullable()->after('routed_to');
            }
            
            // last_updated is used in your controller
            if (!Schema::hasColumn('complaints', 'last_updated')) {
                $table->timestamp('last_updated')->nullable()->after('updated_at');
            }
            
            // Add foreign key constraints if columns exist as foreign keys
            if (Schema::hasColumn('complaints', 'assigned_to')) {
                $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
            }
        });
    }

    public function down()
    {
        Schema::table('complaints', function (Blueprint $table) {
            $columns = [
                'sender_dpmg_name',
                'sender_division_name', 
                'sender_location_name',
                'receiver_dpmg_name',
                'receiver_division_name',
                'current_division',
                'last_updated'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('complaints', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};