<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class EnsureAdminExists extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:ensure 
                            {--force : Force recreate admin even if exists}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Ensure the default admin account exists in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $adminEmail = 'admin@ehr-system.com';
        $adminPassword = 'admin123456';
        $adminName = 'System Administrator';

        $admin = User::where('email', $adminEmail)->first();

        if ($admin && !$this->option('force')) {
            // Check if admin role is correct
            if ($admin->role !== 'admin') {
                $admin->role = 'admin';
                $admin->save();
                $this->info('✅ Admin role updated to "admin"');
            } else {
                $this->info('✅ Admin account already exists');
                $this->line('   Email: ' . $adminEmail);
                $this->line('   ID: ' . $admin->id);
            }
            return Command::SUCCESS;
        }

        // Create or update admin
        if ($admin && $this->option('force')) {
            $admin->name = $adminName;
            $admin->password = Hash::make($adminPassword);
            $admin->role = 'admin';
            $admin->email_verified_at = now();
            $admin->save();
            $this->warn('⚠️  Admin account updated (force mode)');
        } else {
            $admin = User::create([
                'name' => $adminName,
                'email' => $adminEmail,
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
            $this->info('✅ Admin account created successfully');
        }

        $this->line('');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->line('👑 ADMIN CREDENTIALS');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->line('📧 Email:    ' . $adminEmail);
        $this->line('🔑 Password: ' . $adminPassword);
        $this->line('👤 Name:     ' . $adminName);
        $this->line('🆔 ID:       ' . $admin->id);
        $this->line('🔐 Role:     admin (Full Access)');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->line('');

        return Command::SUCCESS;
    }
}
