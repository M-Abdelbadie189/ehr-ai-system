<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates or updates the default admin account with full permissions
     * 
     * This seeder ensures that an admin account always exists in the system.
     * The admin has full access to all features and can perform any action.
     */
    public function run(): void
    {
        $adminEmail = 'admin@ehr-system.com';
        $adminPassword = 'admin123456';
        $adminName = 'System Administrator';

        // Use updateOrCreate to ensure admin always exists and is up-to-date
        $admin = User::updateOrCreate(
            [
                'email' => $adminEmail,
            ],
            [
                'name' => $adminName,
                'password' => Hash::make($adminPassword),
                'role' => 'admin', // Always ensure role is admin
                'email_verified_at' => now(), // Mark as verified
            ]
        );

        // Force update role to admin (in case it was changed)
        if ($admin->role !== 'admin') {
            $admin->role = 'admin';
            $admin->save();
        }

        // Display success message
        if ($admin->wasRecentlyCreated) {
            $this->command->info('✅ Admin account created successfully!');
        } else {
            $this->command->info('✅ Admin account already exists - verified and updated.');
        }

        $this->command->line('');
        $this->command->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->line('👑 ADMIN CREDENTIALS');
        $this->command->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->line('📧 Email:    ' . $adminEmail);
        $this->command->line('🔑 Password: ' . $adminPassword);
        $this->command->line('👤 Name:     ' . $adminName);
        $this->command->line('🆔 ID:       ' . $admin->id);
        $this->command->line('🔐 Role:     admin (Full Access)');
        $this->command->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->line('');
        $this->command->warn('⚠️  SECURITY WARNING: Change the default password in production!');
        $this->command->line('');
        $this->command->info('📋 Admin Permissions:');
        $this->command->line('   ✅ Manage all users (create, update, delete)');
        $this->command->line('   ✅ Grant/revoke admin privileges');
        $this->command->line('   ✅ Manage all drugs');
        $this->command->line('   ✅ View all prescriptions');
        $this->command->line('   ✅ Manage doctor schedules');
        $this->command->line('   ✅ Send notifications to any user');
        $this->command->line('   ✅ Access all API endpoints');
        $this->command->line('');
    }
}
