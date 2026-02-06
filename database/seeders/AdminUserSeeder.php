<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@further.com',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        // Create sample users for each role
        $users = [
            ['name' => 'Manager User', 'email' => 'manager@further.com', 'role' => 'manager'],
            ['name' => 'Supervisor User', 'email' => 'supervisor@further.com', 'role' => 'supervisor'],
            ['name' => 'QC User', 'email' => 'qc@further.com', 'role' => 'quality_control'],
            ['name' => 'Foreman User', 'email' => 'foreman@further.com', 'role' => 'foreman'],
            ['name' => 'Ketua Regu User', 'email' => 'ketuaregu@further.com', 'role' => 'ketua_regu'],
            ['name' => 'Checker User', 'email' => 'checker@further.com', 'role' => 'checker'],
            ['name' => 'Operator User', 'email' => 'operator@further.com', 'role' => 'operator'],
        ];

        foreach ($users as $userData) {
            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make('password'),
            ]);
            $user->assignRole($userData['role']);
        }
    }
}
