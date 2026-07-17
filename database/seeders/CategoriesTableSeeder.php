<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // SLT Categories (service_id = 1)
            ['service_id' => 1, 'category_name' => 'Refund', 'slug' => 'refund', 'sla_hours' => 24, 'require_refund' => true],
            ['service_id' => 1, 'category_name' => 'Transfer to correct number', 'slug' => 'transfer-number', 'sla_hours' => 24, 'require_refund' => false],
            ['service_id' => 1, 'category_name' => 'Cancel the refund request', 'slug' => 'cancel-refund', 'sla_hours' => 48, 'require_refund' => false],
            
            // Water Bill Categories (service_id = 2)
            ['service_id' => 2, 'category_name' => 'Refund', 'slug' => 'refund', 'sla_hours' => 24, 'require_refund' => true],
            ['service_id' => 2, 'category_name' => 'Transfer to correct number', 'slug' => 'transfer-number', 'sla_hours' => 24, 'require_refund' => false],
            ['service_id' => 2, 'category_name' => 'Cancel the refund request', 'slug' => 'cancel-refund', 'sla_hours' => 48, 'require_refund' => false],
            
            // Holiday Home Categories (service_id = 3)
            ['service_id' => 3, 'category_name' => 'Postpone the date', 'slug' => 'postpone', 'sla_hours' => 24, 'require_refund' => false],
            ['service_id' => 3, 'category_name' => 'Cancel the Booking', 'slug' => 'cancel-booking', 'sla_hours' => 24, 'require_refund' => true],
            
            // User Registration Categories (service_id = 4)
            ['service_id' => 4, 'category_name' => 'New registration', 'slug' => 'new-registration', 'sla_hours' => 48, 'require_refund' => false],
            ['service_id' => 4, 'category_name' => 'Post office change', 'slug' => 'office-change', 'sla_hours' => 72, 'require_refund' => false],
            
            // Mobitel Categories (service_id = 5)
            ['service_id' => 5, 'category_name' => 'Transfer to correct number', 'slug' => 'transfer-number', 'sla_hours' => 24, 'require_refund' => false],
            ['service_id' => 5, 'category_name' => 'Refund', 'slug' => 'refund', 'sla_hours' => 24, 'require_refund' => true],
            
            // PMT Categories (service_id = 6)
            ['service_id' => 6, 'category_name' => 'Name Change', 'slug' => 'name-change', 'sla_hours' => 48, 'require_refund' => false],
            
            // OSF Categories (service_id = 7)
            ['service_id' => 7, 'category_name' => 'Refund', 'slug' => 'refund', 'sla_hours' => 24, 'require_refund' => true],
            ['service_id' => 7, 'category_name' => 'Transfer to correct police station', 'slug' => 'transfer-police', 'sla_hours' => 24, 'require_refund' => false],
            ['service_id' => 7, 'category_name' => 'Transfer to correct customer ID', 'slug' => 'transfer-customer', 'sla_hours' => 24, 'require_refund' => false],
            ['service_id' => 7, 'category_name' => 'Transfer to correct offence date', 'slug' => 'transfer-date', 'sla_hours' => 24, 'require_refund' => false],
            ['service_id' => 7, 'category_name' => 'Transfer to correct offence number', 'slug' => 'transfer-offence', 'sla_hours' => 24, 'require_refund' => false],
            ['service_id' => 7, 'category_name' => 'Cancel the refund request', 'slug' => 'cancel-refund', 'sla_hours' => 48, 'require_refund' => false],
            
            // Insurance Companies Categories (service_id = 8)
            ['service_id' => 8, 'category_name' => 'Refund', 'slug' => 'refund', 'sla_hours' => 24, 'require_refund' => true],
            ['service_id' => 8, 'category_name' => 'Transfer to correct policy number', 'slug' => 'transfer-policy', 'sla_hours' => 24, 'require_refund' => false],
            ['service_id' => 8, 'category_name' => 'Cancel the refund request', 'slug' => 'cancel-refund', 'sla_hours' => 48, 'require_refund' => false],
            
            // NSB Categories (service_id = 9)
            ['service_id' => 9, 'category_name' => 'New registration', 'slug' => 'new-registration', 'sla_hours' => 48, 'require_refund' => false],
            ['service_id' => 9, 'category_name' => 'Post office change', 'slug' => 'office-change', 'sla_hours' => 72, 'require_refund' => false],
        ];

        DB::table('categories')->insert($categories);
    }
}