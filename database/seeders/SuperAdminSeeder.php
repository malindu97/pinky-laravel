<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get credentials from environment or use defaults
        $email = env('SUPER_ADMIN_EMAIL', 'admin@pinky.com');
        $username = env('SUPER_ADMIN_USERNAME', 'superadmin');
        $password = env('SUPER_ADMIN_PASSWORD', 'admin123');
        $fullName = env('SUPER_ADMIN_NAME', 'Super Administrator');

        // Check if super admin already exists
        $superAdmin = Admin::where('email', $email)->first();

        if (!$superAdmin) {
            Admin::create([
                'full_name' => $fullName,
                'username' => $username,
                'email' => $email,
                'password' => $password, // Will be hashed automatically by the model's mutator
            ]);

            $this->command->info('Super admin created successfully!');
            $this->command->info('Email: ' . $email);
            $this->command->info('Username: ' . $username);
            $this->command->info('Password: ' . $password);
            $this->command->warn('IMPORTANT: Please change the password after first login!');
        } else {
            $this->command->info('Super admin already exists. Skipping...');
        }
    }
}

