<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use Illuminate\Console\Command;

class ShowAppointments extends Command
{
    protected $signature = 'db:show-appointments';
    protected $description = 'Display all appointments in the database';

    public function handle()
    {
        $appointments = Appointment::with(['doctor', 'patient'])
            ->orderBy('datetime', 'desc')
            ->get();
        
        if ($appointments->isEmpty()) {
            $this->warn('No appointments found.');
            return;
        }
        
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('📅 Appointments in Database');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        $headers = ['ID', 'Patient', 'Doctor', 'DateTime', 'Status', 'Created At'];
        $rows = [];
        
        foreach ($appointments as $appointment) {
            $rows[] = [
                $appointment->id,
                $appointment->patient->name,
                $appointment->doctor->name,
                $appointment->datetime->format('Y-m-d H:i'),
                $appointment->status,
                $appointment->created_at->format('Y-m-d H:i:s'),
            ];
        }
        
        $this->table($headers, $rows);
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info("Total: {$appointments->count()} appointment(s)");
    }
}
