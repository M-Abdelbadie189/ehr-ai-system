<?php

namespace App\Console\Commands;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Console\Command;

class ShowNotifications extends Command
{
    protected $signature = 'db:show-notifications {--user= : Filter by user ID}';
    protected $description = 'Display all notifications in the database';

    public function handle()
    {
        $userId = $this->option('user');
        
        $query = Notification::with('user');
        if ($userId) {
            $query->where('user_id', $userId);
        }
        
        $notifications = $query->orderBy('created_at', 'desc')->get();
        
        if ($notifications->isEmpty()) {
            $this->warn('No notifications found.');
            return;
        }
        
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('🔔 Notifications in Database' . ($userId ? " (User ID: {$userId})" : ''));
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        $headers = ['ID', 'User', 'Title', 'Type', 'Read', 'Created At'];
        $rows = [];
        
        foreach ($notifications as $notification) {
            $rows[] = [
                $notification->id,
                $notification->user->name,
                substr($notification->title, 0, 30),
                $notification->type ?? 'N/A',
                $notification->read_at ? '✅ Yes' : '❌ No',
                $notification->created_at->format('Y-m-d H:i:s'),
            ];
        }
        
        $this->table($headers, $rows);
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info("Total: {$notifications->count()} notification(s)");
        $this->info('');
        $this->info('💡 Tip: Use "php artisan db:show-notifications --user=3" to filter by user');
    }
}
