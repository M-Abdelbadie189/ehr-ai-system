<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ShowUsers extends Command
{
    protected $signature = 'db:show-users {--role= : Filter by role}';
    protected $description = 'Display all users in the database';

    public function handle()
    {
        $role = $this->option('role');
        
        $query = User::query();
        if ($role) {
            $query->where('role', $role);
        }
        
        $users = $query->orderBy('id')->get();
        
        if ($users->isEmpty()) {
            $this->warn('No users found.');
            return;
        }
        
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('👥 Users in Database' . ($role ? " (Role: {$role})" : ''));
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        $headers = ['ID', 'Name', 'Email', 'Role', 'Created At'];
        $rows = [];
        
        foreach ($users as $user) {
            $rows[] = [
                $user->id,
                $user->name,
                $user->email,
                $user->role,
                $user->created_at->format('Y-m-d H:i:s'),
            ];
        }
        
        $this->table($headers, $rows);
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info("Total: {$users->count()} user(s)");
    }
}
