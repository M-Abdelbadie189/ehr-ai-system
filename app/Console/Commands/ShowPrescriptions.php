<?php

namespace App\Console\Commands;

use App\Models\Prescription;
use Illuminate\Console\Command;

class ShowPrescriptions extends Command
{
    protected $signature = 'db:show-prescriptions {--id= : Show specific prescription by ID}';
    protected $description = 'Display all prescriptions in the database';

    public function handle()
    {
        $id = $this->option('id');
        
        if ($id) {
            $prescription = Prescription::with(['patient', 'doctor', 'items.drug'])->find($id);
            
            if (!$prescription) {
                $this->error("Prescription with ID {$id} not found.");
                return;
            }
            
            $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            $this->info("📝 Prescription #{$prescription->id}");
            $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            $this->info("Patient: {$prescription->patient->name} (ID: {$prescription->patient_id})");
            $this->info("Doctor: {$prescription->doctor->name} (ID: {$prescription->doctor_id})");
            $this->info("Status: {$prescription->status}");
            $this->info("Notes: " . ($prescription->notes ?? 'N/A'));
            $this->info("Items Count: " . $prescription->items->count());
            $this->info("Created: {$prescription->created_at->format('Y-m-d H:i:s')}");
            
            if ($prescription->items->isNotEmpty()) {
                $this->info('');
                $this->info('Items:');
                $this->table(
                    ['ID', 'Drug', 'Quantity', 'Available', 'Expected Date'],
                    $prescription->items->map(function ($item) {
                        return [
                            $item->id,
                            $item->drug->name,
                            $item->quantity,
                            $item->is_available ? '✅ Yes' : '❌ No',
                            $item->expected_date ? $item->expected_date->format('Y-m-d') : 'N/A',
                        ];
                    })->toArray()
                );
            }
            
            return;
        }
        
        $prescriptions = Prescription::with(['patient', 'doctor'])->orderBy('id', 'desc')->get();
        
        if ($prescriptions->isEmpty()) {
            $this->warn('No prescriptions found.');
            return;
        }
        
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('📝 Prescriptions in Database');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        $headers = ['ID', 'Patient', 'Doctor', 'Status', 'Items', 'Created At'];
        $rows = [];
        
        foreach ($prescriptions as $prescription) {
            $rows[] = [
                $prescription->id,
                $prescription->patient->name,
                $prescription->doctor->name,
                $prescription->status,
                $prescription->items->count(),
                $prescription->created_at->format('Y-m-d H:i:s'),
            ];
        }
        
        $this->table($headers, $rows);
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info("Total: {$prescriptions->count()} prescription(s)");
        $this->info('');
        $this->info('💡 Tip: Use "php artisan db:show-prescriptions --id=1" to see details');
    }
}
