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
        // IMPORTANT: AdminSeeder must run first to ensure admin account exists
        $this->call([
            AdminSeeder::class,      // Always create admin first
            TestUsersSeeder::class,  // Then create test users
            DrugSeeder::class,       // Then create test drugs
        ]);
    }
}
