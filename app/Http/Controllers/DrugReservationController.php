<?php

namespace App\Http\Controllers;

use App\Models\DrugReservation;
use App\Models\Drug;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class DrugReservationController extends Controller
{
    
    public function store(Request $request)
    {
        try {
            // Only patients can reserve drugs
            if (Auth::user()->role !== 'patient') {
                return response()->json([
                    'message' => 'Only patients can reserve drugs'
                ], 403);
            }

            $validated = $request->validate([
                'drug_id' => 'required|exists:drugs,id',
                'quantity' => 'required|integer|min:1|max:1000',
                'notes' => 'nullable|string|max:500',
            ]);

            $drug = Drug::find($validated['drug_id']);
            if (!$drug) {
                return response()->json(['message' => 'Drug not found'], 404);
            }

            if ($drug->stock >= $validated['quantity']) {
                return response()->json([
                    'message' => 'Drug is available in stock. No reservation needed.',
                    'available_stock' => $drug->stock,
                    'drug' => $drug
                ], 422);
            }

            $lastReservation = DrugReservation::where('drug_id', $drug->id)
                ->where('status', 'pending')
                ->orderBy('priority', 'desc')
                ->orderBy('created_at', 'desc')
                ->first();

            $priority = $lastReservation ? $lastReservation->priority + 1 : 1;

            // Create reservation
            $reservation = DrugReservation::create([
                'patient_id' => Auth::id(),
                'drug_id' => $validated['drug_id'],
                'quantity' => $validated['quantity'],
                'status' => 'pending',
                'priority' => $priority,
                'notes' => $validated['notes'] ?? null,
            ]);

            $reservation->load(['drug', 'patient']);

            // Notify admin and pharmacist about new reservation
            try {
                $admins = \App\Models\User::whereIn('role', ['admin', 'pharmacist'])->get();
                foreach ($admins as $admin) {
                    Notification::create([
                        'user_id' => $admin->id,
                        'title' => 'New Drug Reservation',
                        'message' => "Patient {$reservation->patient->name} reserved {$validated['quantity']} units of {$drug->name}. Current stock: {$drug->stock} units.",
                        'type' => 'pharmacy',
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Failed to create admin notification: ' . $e->getMessage());
            }

            return response()->json([
                'message' => 'Drug reservation created successfully. You will be notified when the drug becomes available.',
                'reservation' => $reservation,
                'position_in_queue' => $priority,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error creating drug reservation: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while creating the reservation',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get patient's reservations
     * GET /api/drug-reservations/my
     */
    public function myReservations()
    {
        try {
            $reservations = DrugReservation::where('patient_id', Auth::id())
                ->with(['drug'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json($reservations);
        } catch (\Exception $e) {
            Log::error('Error fetching reservations: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while fetching reservations',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get all pending reservations (Pharmacist/Admin only)
     * GET /api/drug-reservations/pending
     */
    public function pendingReservations(Request $request)
    {
        try {
            $user = Auth::user();
            if (!in_array($user->role, ['pharmacist', 'admin'])) {
                return response()->json([
                    'message' => 'Only pharmacists or admins can view pending reservations'
                ], 403);
            }

            $drugId = $request->query('drug_id');

            $query = DrugReservation::where('status', 'pending')
                ->with(['drug', 'patient']);

            if ($drugId) {
                $query->where('drug_id', $drugId);
            }

            $reservations = $query->orderBy('priority', 'asc')
                ->orderBy('created_at', 'asc')
                ->get();

            return response()->json($reservations);
        } catch (\Exception $e) {
            Log::error('Error fetching pending reservations: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while fetching pending reservations',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Cancel a reservation (Patient only)
     * DELETE /api/drug-reservations/{reservation}
     */
    public function cancel(DrugReservation $reservation)
    {
        try {
            // Only the patient who made the reservation can cancel it
            if ($reservation->patient_id !== Auth::id()) {
                return response()->json([
                    'message' => 'Unauthorized to cancel this reservation'
                ], 403);
            }

            if ($reservation->status !== 'pending') {
                return response()->json([
                    'message' => 'Only pending reservations can be cancelled'
                ], 422);
            }

            $reservation->status = 'cancelled';
            $reservation->save();

            return response()->json([
                'message' => 'Reservation cancelled successfully',
                'reservation' => $reservation
            ]);
        } catch (\Exception $e) {
            Log::error('Error cancelling reservation: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while cancelling the reservation',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}
