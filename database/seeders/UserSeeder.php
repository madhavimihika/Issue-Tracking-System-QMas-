<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Demo users for testing
        User::create([
            'name' => 'Branch Staff',
            'email' => 'staff@slpostal.lk',
            'password' => Hash::make('password123'),
            'role' => 'branch_staff',
        ]);

        User::create([
            'name' => 'Division IT',
            'email' => 'it@slpostal.lk',
            'password' => Hash::make('password123'),
            'role' => 'division_it',
        ]);

        User::create([
            'name' => 'Division Help Desk',
            'email' => 'helpdesk@slpostal.lk',
            'password' => Hash::make('password123'),
            'role' => 'division_helpdesk',
        ]);

        User::create([
            'name' => 'Regional DPMG',
            'email' => 'dpmg@slpostal.lk',
            'password' => Hash::make('password123'),
            'role' => 'dpmg',
        ]);

        User::create([
            'name' => 'Post Master General',
            'email' => 'pmg@slpostal.lk',
            'password' => Hash::make('password123'),
            'role' => 'pmg',
        ]);

        User::create([
            'name' => 'Administrator',
            'email' => 'admin@slpostal.lk',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }
}
