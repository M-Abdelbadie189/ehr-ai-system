<?php

namespace App\Console\Commands;

use App\Models\Drug;
use Illuminate\Console\Command;

class ShowDrugs extends Command
{
    protected $signature = 'db:show-drugs';
    protected $description = 'Display all drugs in the database';

    public function handle()
    {
        $drugs = Drug::orderBy('id')->get();
        
        if ($drugs->isEmpty()) {
            $this->warn('No drugs found.');
            return;
        }
        
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('💊 Drugs in Database');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        $headers = ['ID', 'Name', 'Stock', 'Status', 'Description'];
        $rows = [];
        
        foreach ($drugs as $drug) {
            $status = $drug->stock > 0 ? '✅ Available' : '❌ Out of Stock';
            $rows[] = [
                $drug->id,
                $drug->name,
                $drug->stock,
                $status,
                substr($drug->description ?? 'N/A', 0, 40) . '...',
            ];
        }
        
        $this->table($headers, $rows);
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info("Total: {$drugs->count()} drug(s)");
    }
}
