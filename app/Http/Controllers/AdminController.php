<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Get all users (Admin only)
     * GET /api/admin/users
     */
    public function index()
    {
        $users = User::select('id', 'name', 'email', 'role', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($users);
    }

    /**
     * Make a user admin (Admin only)
     * POST /api/admin/users/{user}/make-admin
     */
    public function makeAdmin(User $user)
    {
        try {
            // Prevent making yourself admin (you're already admin)
            if ($user->id === Auth::id()) {
                return response()->json([
                    'message' => 'You are already an admin'
                ], 422);
            }

            // Check if user is already admin
            if ($user->role === 'admin') {
                return response()->json([
                    'message' => 'User is already an admin'
                ], 422);
            }

            $user->role = 'admin';
            $user->save();

            return response()->json([
                'message' => 'User has been granted admin access',
                'user' => $user->only(['id', 'name', 'email', 'role']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while granting admin access',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Remove admin role from a user (Admin only)
     * POST /api/admin/users/{user}/remove-admin
     */
    public function removeAdmin(User $user)
    {
        try {
            // Prevent removing admin from yourself
            if ($user->id === Auth::id()) {
                return response()->json([
                    'message' => 'You cannot remove admin role from yourself'
                ], 422);
            }

            // Check if user is not admin
            if ($user->role !== 'admin') {
                return response()->json([
                    'message' => 'User is not an admin'
                ], 422);
            }

            // Set role to patient by default (you can change this logic)
            $user->role = 'patient';
            $user->save();

            return response()->json([
                'message' => 'Admin role has been removed from user',
                'user' => $user->only(['id', 'name', 'email', 'role']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while removing admin role',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get user details (Admin only)
     * GET /api/admin/users/{user}
     */
    public function show(User $user)
    {
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'created_at' => $user->created_at,
            'prescriptions_as_patient' => $user->prescriptionsAsPatient()->count(),
            'prescriptions_as_doctor' => $user->prescriptionsAsDoctor()->count(),
            'appointments_as_patient' => $user->appointmentsAsPatient()->count(),
            'appointments_as_doctor' => $user->appointmentsAsDoctor()->count(),
        ]);
    }
}
