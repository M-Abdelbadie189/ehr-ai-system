<?php

namespace Database\Seeders;

use App\Models\Drug;
use Illuminate\Database\Seeder;

class DrugSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates test drugs for testing
     */
    public function run(): void
    {
        $drugs = [
            [
                'name' => 'Paracetamol 500mg',
                'stock' => 100,
                'description' => 'Pain reliever and fever reducer',
            ],
            [
                'name' => 'Amoxicillin 250mg',
                'stock' => 50,
                'description' => 'Antibiotic for bacterial infections',
            ],
            [
                'name' => 'Ibuprofen 400mg',
                'stock' => 75,
                'description' => 'Anti-inflammatory and pain reliever',
            ],
            [
                'name' => 'Aspirin 100mg',
                'stock' => 0, // غير متوفر
                'description' => 'Blood thinner and pain reliever',
            ],
            [
                'name' => 'Vitamin D 1000IU',
                'stock' => 200,
                'description' => 'Vitamin supplement',
            ],
            [
                'name' => 'Cough Syrup',
                'stock' => 30,
                'description' => 'Cough suppressant',
            ],
            [
                'name' => 'Antihistamine Tablets',
                'stock' => 0, // غير متوفر
                'description' => 'For allergies',
            ],
            [
                'name' => 'Antacid Tablets',
                'stock' => 150,
                'description' => 'For stomach acidity',
            ],
        ];

        foreach ($drugs as $drug) {
            Drug::firstOrCreate(
                ['name' => $drug['name']],
                $drug
            );
        }

        $this->command->info('✅ Test drugs created successfully!');
        $this->command->info('');
        $this->command->info('📋 Available Drugs:');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        $allDrugs = Drug::all();
        foreach ($allDrugs as $drug) {
            $status = $drug->stock > 0 ? '✅ Available' : '❌ Out of Stock';
            $this->command->info("ID: {$drug->id} | {$drug->name} | Stock: {$drug->stock} | {$status}");
        }
        
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    }
}

