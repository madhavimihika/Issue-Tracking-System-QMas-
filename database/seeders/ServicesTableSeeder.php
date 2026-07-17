<?php
// database/seeders/ServicesTableSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ServicesTableSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks
        Schema::disableForeignKeyConstraints();
        DB::table('services')->truncate();
        Schema::enableForeignKeyConstraints();

        $services = [
            // Telecom Services
            [
                'service_code' => 'SLT',
                'service_name' => 'SLT',
                'category' => 'Telecommunications',
                'icon_class' => 'bi-wifi',
                'description' => 'Sri Lanka Telecom fixed line, broadband, fiber optic services and bill payments',
                'provider' => 'Sri Lanka Telecom',
                'contact_number' => '1212',
                'website_url' => 'https://www.slt.lk',
                'is_active' => true,
                'priority' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_code' => 'MOBITEL',
                'service_name' => 'Mobitel',
                'category' => 'Telecommunications',
                'icon_class' => 'bi-phone',
                'description' => 'Mobitel mobile network services, data plans, postpaid and prepaid payments',
                'provider' => 'Mobitel (Pvt) Ltd',
                'contact_number' => '1717',
                'website_url' => 'https://www.mobitel.lk',
                'is_active' => true,
                'priority' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Utility Services
            [
                'service_code' => 'WATER',
                'service_name' => 'Water Bill',
                'category' => 'Utilities',
                'icon_class' => 'bi-droplet',
                'description' => 'Water supply billing, payment services, and supply issues reporting',
                'provider' => 'National Water Supply & Drainage Board',
                'contact_number' => '1939',
                'website_url' => 'https://www.waterboard.lk',
                'is_active' => true,
                'priority' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Real Estate/Holiday
            [
                'service_code' => 'HOLIDAY',
                'service_name' => 'Holiday Home',
                'category' => 'Real Estate',
                'icon_class' => 'bi-house-heart',
                'description' => 'Holiday home rentals, bookings, property management and maintenance',
                'provider' => 'Various Providers',
                'is_active' => true,
                'priority' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Registration Service
            [
                'service_code' => 'USER_REG',
                'service_name' => 'User Registration',
                'category' => 'Account Management',
                'icon_class' => 'bi-person-badge',
                'description' => 'New user registration, account management, and profile updates',
                'provider' => 'System Admin',
                'is_active' => true,
                'priority' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // PMT Service with sub-services stored as JSON
            [
                'service_code' => 'PMT',
                'service_name' => 'PMT',
                'category' => 'Payment Management',
                'icon_class' => 'bi-receipt',
                'description' => 'Payment Management Tool for financial transactions',
                'sub_services' => json_encode(['PMT Issued', 'PMT Paid', 'PMT Unpaid']),
                'provider' => 'Financial Services Department',
                'is_active' => true,
                'priority' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // OSF Service
            [
                'service_code' => 'OSF',
                'service_name' => 'OSF',
                'category' => 'Financial Services',
                'icon_class' => 'bi-shield-check',
                'description' => 'Online Service Financial management platform for handling financial operations',
                'provider' => 'Financial Services Department',
                'is_active' => true,
                'priority' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Insurance Companies (Individual entries for better tracking)
            [
                'service_code' => 'CEYLINCO',
                'service_name' => 'Ceylinco Life',
                'category' => 'Insurance',
                'icon_class' => 'bi-shield-plus',
                'description' => 'Life insurance policies, claims processing, and premium payments',
                'provider' => 'Ceylinco Life Insurance',
                'contact_number' => '1987',
                'website_url' => 'https://www.ceylincolife.com',
                'is_active' => true,
                'priority' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_code' => 'FAIRFIRST',
                'service_name' => 'Fairfirst',
                'category' => 'Insurance',
                'icon_class' => 'bi-shield-check',
                'description' => 'General insurance and life insurance services',
                'provider' => 'Fairfirst Insurance',
                'contact_number' => '1333',
                'website_url' => 'https://www.fairfirst.lk',
                'is_active' => true,
                'priority' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_code' => 'COOPERATIVE',
                'service_name' => 'Co-operative',
                'category' => 'Insurance',
                'icon_class' => 'bi-people',
                'description' => 'Co-operative insurance services for members',
                'provider' => 'Co-operative Insurance Company',
                'is_active' => true,
                'priority' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_code' => 'ALLIANZE',
                'service_name' => 'Allianze',
                'category' => 'Insurance',
                'icon_class' => 'bi-building',
                'description' => 'General insurance, health insurance, and motor vehicle insurance',
                'provider' => 'Allianz Insurance Lanka',
                'contact_number' => '1988',
                'website_url' => 'https://www.allianz.lk',
                'is_active' => true,
                'priority' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_code' => 'AMANA',
                'service_name' => 'Amana',
                'category' => 'Insurance',
                'icon_class' => 'bi-star',
                'description' => 'Takaful insurance solutions compliant with Islamic principles',
                'provider' => 'Amana Takaful PLC',
                'is_active' => true,
                'priority' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_code' => 'SANASA',
                'service_name' => 'Sanasa',
                'category' => 'Insurance',
                'icon_class' => 'bi-hand-thumbs-up',
                'description' => 'Sanasa Insurance services for members and cooperative societies',
                'provider' => 'Sanasa Insurance Company',
                'is_active' => true,
                'priority' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_code' => 'AAIB',
                'service_name' => 'AAIB',
                'category' => 'Insurance',
                'icon_class' => 'bi-bank2',
                'description' => 'AAIB insurance services and claims processing',
                'provider' => 'AAIB Insurance',
                'is_active' => true,
                'priority' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Banking Services
            [
                'service_code' => 'NSB',
                'service_name' => 'NSB',
                'category' => 'Banking',
                'icon_class' => 'bi-piggy-bank',
                'description' => 'National Savings Bank savings accounts, fixed deposits, loans, and investments',
                'provider' => 'National Savings Bank',
                'contact_number' => '1990',
                'website_url' => 'https://www.nsb.lk',
                'is_active' => true,
                'priority' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert all services
        foreach ($services as $service) {
            DB::table('services')->insert($service);
        }

        // Output success message
        $this->command->info('Services seeded successfully! Total: ' . count($services));
    }
}