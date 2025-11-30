<?php

namespace App\Console\Commands;

use App\Models\PrescriptionItem;
use Illuminate\Console\Command;

class ShowPrescriptionItems extends Command
{
    protected $signature = 'db:show-prescription-items {--prescription= : Filter by prescription ID}';
    protected $description = 'Display all prescription items in the database';

    public function handle()
    {
        $prescriptionId = $this->option('prescription');
        
        $query = PrescriptionItem::with(['drug', 'prescription.patient', 'prescription.doctor']);
        if ($prescriptionId) {
            $query->where('prescription_id', $prescriptionId);
        }
        
        $items = $query->orderBy('id')->get();
        
        if ($items->isEmpty()) {
            $this->warn('No prescription items found.');
            return;
        }
        
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('💊 Prescription Items in Database' . ($prescriptionId ? " (Prescription ID: {$prescriptionId})" : ''));
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        $headers = ['ID', 'Prescription', 'Drug', 'Quantity', 'Available', 'Expected Date', 'Created At'];
        $rows = [];
        
        foreach ($items as $item) {
            $rows[] = [
                $item->id,
                "Prescription #{$item->prescription_id}",
                $item->drug->name,
                $item->quantity,
                $item->is_available ? '✅ Yes' : '❌ No',
                $item->expected_date ? $item->expected_date->format('Y-m-d') : 'N/A',
                $item->created_at->format('Y-m-d H:i:s'),
            ];
        }
        
        $this->table($headers, $rows);
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info("Total: {$items->count()} item(s)");
        $this->info('');
        $this->info('💡 Tip: Use "php artisan db:show-prescription-items --prescription=1" to filter');
    }
}
