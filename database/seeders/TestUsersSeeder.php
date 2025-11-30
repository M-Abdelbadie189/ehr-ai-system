<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates test users for different roles
     */
    public function run(): void
    {
        // Create Doctor
        $doctor = User::firstOrCreate(
            ['email' => 'doctor@example.com'],
            [
                'name' => 'Dr. Ahmed Mohamed',
                'email' => 'doctor@example.com',
                'password' => Hash::make('password'),
                'role' => 'doctor',
            ]
        );

        // Create Patient
        $patient = User::firstOrCreate(
            ['email' => 'patient@example.com'],
            [
                'name' => 'Ahmed Patient',
                'email' => 'patient@example.com',
                'password' => Hash::make('password'),
                'role' => 'patient',
            ]
        );

        // Create Pharmacist
        $pharmacist = User::firstOrCreate(
            ['email' => 'pharmacist@example.com'],
            [
                'name' => 'Pharmacy Manager',
                'email' => 'pharmacist@example.com',
                'password' => Hash::make('password'),
                'role' => 'pharmacist',
            ]
        );

        // Create Employee
        $employee = User::firstOrCreate(
            ['email' => 'employee@example.com'],
            [
                'name' => 'Reception Employee',
                'email' => 'employee@example.com',
                'password' => Hash::make('password'),
                'role' => 'employee',
            ]
        );

        // Create additional test users
        User::firstOrCreate(
            ['email' => 'doctor2@example.com'],
            [
                'name' => 'Dr. Sara Ali',
                'email' => 'doctor2@example.com',
                'password' => Hash::make('password'),
                'role' => 'doctor',
            ]
        );

        User::firstOrCreate(
            ['email' => 'patient2@example.com'],
            [
                'name' => 'Fatima Patient',
                'email' => 'patient2@example.com',
                'password' => Hash::make('password'),
                'role' => 'patient',
            ]
        );

        $this->command->info('✅ Test users created successfully!');
        $this->command->info('');
        $this->command->info('📋 Test Users Credentials:');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('👨‍⚕️  Doctor:');
        $this->command->info('   Email: doctor@example.com');
        $this->command->info('   Password: password');
        $this->command->info('');
        $this->command->info('👨‍⚕️  Doctor 2:');
        $this->command->info('   Email: doctor2@example.com');
        $this->command->info('   Password: password');
        $this->command->info('');
        $this->command->info('👤 Patient:');
        $this->command->info('   Email: patient@example.com');
        $this->command->info('   Password: password');
        $this->command->info('');
        $this->command->info('👤 Patient 2:');
        $this->command->info('   Email: patient2@example.com');
        $this->command->info('   Password: password');
        $this->command->info('');
        $this->command->info('💊 Pharmacist:');
        $this->command->info('   Email: pharmacist@example.com');
        $this->command->info('   Password: password');
        $this->command->info('');
        $this->command->info('👔 Employee:');
        $this->command->info('   Email: employee@example.com');
        $this->command->info('   Password: password');
        $this->command->info('');
        $this->command->info('👑 Admin:');
        $this->command->info('   Email: admin@ehr-system.com');
        $this->command->info('   Password: admin123456');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    }
}

