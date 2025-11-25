<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ]
        );

        // Create EazyPack India Admin
        User::updateOrCreate(
            ['email' => 'admin@eazypackindia.com'],
            [
                'name' => 'EazyPack Admin',
                'password' => bcrypt('EazypackIndia1100@'),
                'role' => 'admin',
            ]
        );

        // Create Manager User
        User::updateOrCreate(
            ['email' => 'manager@manager.com'],
            [
                'name' => 'Manager User',
                'password' => bcrypt('manager123'),
                'role' => 'manager',
                'status' => 'approved',
            ]
        );

        // Create Employee User
        User::updateOrCreate(
            ['email' => 'employee@employee.com'],
            [
                'name' => 'Employee User',
                'password' => bcrypt('employee123'),
                'role' => 'employee',
            ]
        );
    }
}
