<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ==========================================
        // Create DPMGs table
        // ==========================================
        if (!Schema::hasTable('dpmgs')) {
            Schema::create('dpmgs', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code')->nullable();
                $table->timestamps();
            });
        }

        // ==========================================
        // Create Divsuprtnds table
        // ==========================================
        if (!Schema::hasTable('divsuprtnds')) {
            Schema::create('divsuprtnds', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code')->nullable();
                $table->unsignedBigInteger('dpmg_id')->nullable();
                $table->timestamps();
            });
        }

        // ==========================================
        // Create Locations table
        // ==========================================
        if (!Schema::hasTable('locations')) {
            Schema::create('locations', function (Blueprint $table) {
                $table->id('location_id');
                $table->string('name');
                $table->string('postal_code')->nullable();
                $table->string('shortcode')->nullable();
                $table->string('type')->nullable();
                $table->string('class')->nullable();
                $table->unsignedBigInteger('divsup_id')->nullable();
                $table->unsignedBigInteger('control_postoffice_id')->nullable();
                $table->timestamps();
            });
        }

        // ==========================================
        // Create or modify Complaints table
        // ==========================================
        if (!Schema::hasTable('complaints')) {
            Schema::create('complaints', function (Blueprint $table) {
                $table->id();
                $table->string('complaint_id')->unique();
                $table->string('ticket_id')->unique();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('service_id')->nullable();
                $table->unsignedBigInteger('category_id')->nullable();
                $table->string('service')->nullable();
                $table->string('category')->nullable();
                $table->text('description');
                $table->string('status')->default('submitted');
                $table->string('priority')->default('medium');
                $table->timestamp('submitted_at')->nullable();
                $table->string('current_division')->nullable();
                $table->string('routed_to')->nullable();
                
                // Sender info
                $table->string('sender_dpmg_name')->nullable();
                $table->string('sender_division_name')->nullable();
                $table->string('sender_location_name')->nullable();
                
                // Receiver info
                $table->string('receiver_dpmg_name')->nullable();
                $table->string('receiver_division_name')->nullable();
                $table->string('receiver_location_name')->nullable();
                
                $table->json('mandatory_fields_data')->nullable();
                $table->json('escalation_history')->nullable();
                $table->timestamp('assigned_date')->nullable();
                $table->timestamp('last_updated')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        } else {
            // Add missing columns to existing complaints table
            Schema::table('complaints', function (Blueprint $table) {
                if (!Schema::hasColumn('complaints', 'sender_dpmg_name')) {
                    $table->string('sender_dpmg_name')->nullable();
                }
                if (!Schema::hasColumn('complaints', 'sender_division_name')) {
                    $table->string('sender_division_name')->nullable();
                }
                if (!Schema::hasColumn('complaints', 'sender_location_name')) {
                    $table->string('sender_location_name')->nullable();
                }
                if (!Schema::hasColumn('complaints', 'receiver_dpmg_name')) {
                    $table->string('receiver_dpmg_name')->nullable();
                }
                if (!Schema::hasColumn('complaints', 'receiver_division_name')) {
                    $table->string('receiver_division_name')->nullable();
                }
                if (!Schema::hasColumn('complaints', 'receiver_location_name')) {
                    $table->string('receiver_location_name')->nullable();
                }
                if (!Schema::hasColumn('complaints', 'routed_to')) {
                    $table->string('routed_to')->nullable();
                }
                if (!Schema::hasColumn('complaints', 'current_division')) {
                    $table->string('current_division')->nullable();
                }
                if (!Schema::hasColumn('complaints', 'soft_deletes')) {
                    $table->softDeletes();
                }
            });
        }
    }

    public function down(): void
    {
        // Don't drop anything in down to be safe
    }
};