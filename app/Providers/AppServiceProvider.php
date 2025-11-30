<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     * Ensures the default admin account exists on application boot.
     */
    public function boot(): void
    {
        // Only check in non-console environment to avoid performance issues
        // Admin will be created via seeder or command in console
        if (!$this->app->runningInConsole()) {
            try {
                $adminEmail = 'admin@ehr-system.com';
                $admin = User::where('email', $adminEmail)->first();

                // If admin doesn't exist, create it automatically
                if (!$admin) {
                    User::create([
                        'name' => 'System Administrator',
                        'email' => $adminEmail,
                        'password' => Hash::make('admin123456'),
                        'role' => 'admin',
                        'email_verified_at' => now(),
                    ]);
                    Log::info('Default admin account auto-created on application boot');
                } elseif ($admin->role !== 'admin') {
                    // Ensure role is always admin
                    $admin->role = 'admin';
                    $admin->save();
                    Log::info('Admin role corrected on application boot');
                }
            } catch (\Exception $e) {
                // Silently fail if database is not ready (e.g., during migrations)
                Log::debug('Could not verify admin account on boot: ' . $e->getMessage());
            }
        }
    }
}
