<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function getNotifications(Request $request)
    {
        // Use Auth::user() instead of $request->user() for better compatibility
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'notifications' => [],
                'unread_count' => 0,
            ], 401);
        }

        // Get unread notifications ordered by created_at desc
        $baseUnreadQuery = Notification::where('user_id', $user->id)
            ->whereNull('read_at');

        // Get unread notifications ordered by created_at desc (newest first)
        $notifications = (clone $baseUnreadQuery)
            ->orderBy('created_at', 'desc')
            ->limit(50) // Limit to 50 most recent notifications
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'icon' => $this->getNotificationIcon($notification->type),
                    'created_at' => $notification->created_at->diffForHumans()
                ];
            });

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => (clone $baseUnreadQuery)->count(),
        ]);
    }

    private function getNotificationIcon($type)
    {
        $icons = [
            // Appointments (المواعيد)
            'attendance' => 'fa-calendar-check',
            'appointment' => 'fa-calendar-alt',
            
            // Drugs & Prescriptions (الأدوية والوصفات)
            'serving' => 'fa-pills',
            'drug' => 'fa-capsules',
            'prescription' => 'fa-file-medical',
            'pharmacy' => 'fa-prescription-bottle',
            
            // General (عام)
            'announcement' => 'fa-bullhorn',
            'info' => 'fa-info-circle',
            'warning' => 'fa-exclamation-triangle',
            'success' => 'fa-check-circle',
            
            // Default
            'default' => 'fa-bell'
        ];

        return $icons[$type] ?? $icons['default'];
    }
}

