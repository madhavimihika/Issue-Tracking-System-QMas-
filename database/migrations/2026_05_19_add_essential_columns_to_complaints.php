<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            // ==========================================
            // CRITICAL COLUMNS FOR COMPLAINT ROUTING
            // ==========================================
             if (!Schema::hasColumn('complaints', 'receiver_division_name')) {
        $table->string('receiver_division_name')->nullable();
           }
        if (!Schema::hasColumn('complaints', 'receiver_location_name')) {
            $table->string('receiver_location_name')->nullable();
            }
        if (!Schema::hasColumn('complaints', 'receiver_dpmg_name')) {
            $table->string('receiver_dpmg_name')->nullable();
        }
        if (!Schema::hasColumn('complaints', 'routed_to')) {
            $table->string('routed_to')->nullable();
        }
         if (!Schema::hasColumn('complaints', 'current_division')) {
            $table->string('current_division')->nullable();
        
            }
            // Sender Information (for tracking who sent the complaint)
            if (!Schema::hasColumn('complaints', 'sender_dpmg_name')) {
                $table->string('sender_dpmg_name')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('complaints', 'sender_division_name')) {
                $table->string('sender_division_name')->nullable()->after('sender_dpmg_name');
            }
            if (!Schema::hasColumn('complaints', 'sender_location_name')) {
                $table->string('sender_location_name')->nullable()->after('sender_division_name');
            }
            
            // Receiver Information (where the complaint is sent) - CRITICAL
            if (!Schema::hasColumn('complaints', 'receiver_dpmg_name')) {
                $table->string('receiver_dpmg_name')->nullable()->after('sender_location_name');
            }
            if (!Schema::hasColumn('complaints', 'receiver_division_name')) {
                $table->string('receiver_division_name')->nullable()->after('receiver_dpmg_name');
            }
            if (!Schema::hasColumn('complaints', 'receiver_location_name')) {
                $table->string('receiver_location_name')->nullable()->after('receiver_division_name');
            }
            
            // Routing Fields - CRITICAL for assigned issues
            if (!Schema::hasColumn('complaints', 'routed_to')) {
                $table->string('routed_to')->nullable()->after('receiver_location_name');
            }
            if (!Schema::hasColumn('complaints', 'current_division')) {
                $table->string('current_division')->nullable()->after('routed_to');
            }
            
            // Basic complaint info
            if (!Schema::hasColumn('complaints', 'title')) {
                $table->string('title')->nullable()->after('category_id');
            }
            if (!Schema::hasColumn('complaints', 'additional_info')) {
                $table->text('additional_info')->nullable()->after('description');
            }
            
            // Status and Resolution tracking
            if (!Schema::hasColumn('complaints', 'resolved_at')) {
                $table->timestamp('resolved_at')->nullable()->after('submitted_at');
            }
            if (!Schema::hasColumn('complaints', 'resolution_notes')) {
                $table->text('resolution_notes')->nullable()->after('last_updated');
            }
            
            // Confirmation and Refund (for receipt-related complaints)
            if (!Schema::hasColumn('complaints', 'is_confirmed')) {
                $table->boolean('is_confirmed')->default(false)->after('status');
            }
            if (!Schema::hasColumn('complaints', 'confirmed_at')) {
                $table->timestamp('confirmed_at')->nullable()->after('is_confirmed');
            }
            if (!Schema::hasColumn('complaints', 'refund_amount')) {
                $table->decimal('refund_amount', 10, 2)->nullable()->after('confirmed_at');
            }
            if (!Schema::hasColumn('complaints', 'refund_status')) {
                $table->enum('refund_status', ['pending', 'approved', 'rejected', 'processed'])->nullable()->after('refund_amount');
            }
            
            // Escalation tracking
            if (!Schema::hasColumn('complaints', 'escalated_from')) {
                $table->string('escalated_from')->nullable()->after('escalation_history');
            }
            if (!Schema::hasColumn('complaints', 'escalated_at')) {
                $table->timestamp('escalated_at')->nullable()->after('escalated_from');
            }
            
            // Foreign key columns (if your schema uses them)
            if (!Schema::hasColumn('complaints', 'division_id')) {
                $table->unsignedBigInteger('division_id')->nullable()->after('dpmg_id');
            }
            if (!Schema::hasColumn('complaints', 'location_id')) {
                $table->unsignedBigInteger('location_id')->nullable()->after('division_id');
            }
            if (!Schema::hasColumn('complaints', 'receiver_dpmg_id')) {
                $table->unsignedBigInteger('receiver_dpmg_id')->nullable();
            }
            if (!Schema::hasColumn('complaints', 'receiver_division_id')) {
                $table->unsignedBigInteger('receiver_division_id')->nullable();
            }
            if (!Schema::hasColumn('complaints', 'receiver_location_id')) {
                $table->unsignedBigInteger('receiver_location_id')->nullable();
            }
            
            // Estimated resolution date
            if (!Schema::hasColumn('complaints', 'estimated_resolution_date')) {
                $table->timestamp('estimated_resolution_date')->nullable()->after('resolved_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $columns = [
                // Routing columns
                'sender_dpmg_name',
                'sender_division_name',
                'sender_location_name',
                'receiver_dpmg_name',
                'receiver_division_name',
                'receiver_location_name',
                'routed_to',
                'current_division',
                // Basic info
                'title',
                'additional_info',
                // Status columns
                'resolved_at',
                'resolution_notes',
                'estimated_resolution_date',
                // Confirmation/Refund
                'is_confirmed',
                'confirmed_at',
                'refund_amount',
                'refund_status',
                // Escalation
                'escalated_from',
                'escalated_at',
                // Foreign keys
                'division_id',
                'location_id',
                'receiver_dpmg_id',
                'receiver_division_id',
                'receiver_location_id',
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('complaints', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};