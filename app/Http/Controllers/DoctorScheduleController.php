<?php

namespace App\Http\Controllers;

use App\Models\DoctorSchedule;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class DoctorScheduleController extends Controller
{
    /**
     * Create or update doctor schedule (Doctor or Admin only)
     * POST /api/doctor-schedules
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            
            // Only doctor or admin can create schedules
            if (!in_array($user->role, ['doctor', 'admin'])) {
                return response()->json([
                    'message' => 'Only doctors or admins can create schedules'
                ], 403);
            }

            $validated = $request->validate([
                'doctor_id' => 'required|exists:users,id',
                'date' => 'required|date|after_or_equal:today',
                'max_appointments' => 'required|integer|min:1|max:100',
                'start_time' => 'nullable|date_format:H:i',
                'end_time' => 'nullable|date_format:H:i',
                'appointment_duration' => 'nullable|integer|min:15|max:120',
                'is_available' => 'nullable|boolean',
            ]);

            // Verify doctor exists and is actually a doctor
            $doctor = User::find($validated['doctor_id']);
            if (!$doctor) {
                return response()->json(['message' => 'Doctor not found'], 404);
            }
            
            if ($doctor->role !== 'doctor') {
                return response()->json([
                    'message' => 'Invalid doctor. User must have doctor role'
                ], 422);
            }

            // If user is doctor, they can only create schedules for themselves
            if ($user->role === 'doctor' && $user->id !== $doctor->id) {
                return response()->json([
                    'message' => 'Doctors can only create schedules for themselves'
                ], 403);
            }

            // Create or update schedule
            $schedule = DoctorSchedule::updateOrCreate(
                [
                    'doctor_id' => $validated['doctor_id'],
                    'date' => $validated['date'],
                ],
                [
                    'max_appointments' => $validated['max_appointments'],
                    'start_time' => $validated['start_time'] ?? '09:00:00',
                    'end_time' => $validated['end_time'] ?? '17:00:00',
                    'appointment_duration' => $validated['appointment_duration'] ?? 30,
                    'is_available' => $validated['is_available'] ?? true,
                ]
            );

            $schedule->load('doctor');

            return response()->json([
                'message' => 'Schedule created/updated successfully',
                'schedule' => $schedule,
                'available_slots' => $schedule->available_slots,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error creating schedule: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while creating the schedule',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get doctor schedules
     * GET /api/doctor-schedules
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            $doctorId = $request->query('doctor_id');

            // If user is doctor, they can only see their own schedules
            if ($user->role === 'doctor') {
                $doctorId = $user->id;
            } elseif ($user->role !== 'admin' && $doctorId && $doctorId != $user->id) {
                return response()->json([
                    'message' => 'Unauthorized to view other doctors\' schedules'
                ], 403);
            }

            $query = DoctorSchedule::with('doctor')
                ->where('date', '>=', Carbon::today());

            if ($doctorId) {
                $query->where('doctor_id', $doctorId);
            }

            $schedules = $query->orderBy('date', 'asc')
                ->orderBy('doctor_id', 'asc')
                ->get()
                ->map(function ($schedule) {
                    return [
                        'id' => $schedule->id,
                        'doctor_id' => $schedule->doctor_id,
                        'doctor_name' => $schedule->doctor->name ?? 'N/A',
                        'date' => $schedule->date instanceof \Carbon\Carbon 
                            ? $schedule->date->format('Y-m-d') 
                            : Carbon::parse($schedule->date)->format('Y-m-d'),
                        'max_appointments' => $schedule->max_appointments,
                        'booked_count' => $schedule->booked_count,
                        'available_slots' => $schedule->available_slots,
                        'start_time' => $schedule->start_time,
                        'end_time' => $schedule->end_time,
                        'appointment_duration' => $schedule->appointment_duration,
                        'is_available' => $schedule->is_available,
                    ];
                });

            return response()->json($schedules);
        } catch (\Exception $e) {
            Log::error('Error fetching schedules: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while fetching schedules',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get available slots for a doctor on a specific date
     * GET /api/doctor-schedules/available-slots
     */
    public function availableSlots(Request $request)
    {
        try {
            $validated = $request->validate([
                'doctor_id' => 'required|exists:users,id',
                'date' => 'required|date|after_or_equal:today',
            ]);

            $doctor = User::find($validated['doctor_id']);
            if (!$doctor || $doctor->role !== 'doctor') {
                return response()->json(['message' => 'Doctor not found'], 404);
            }

            $schedule = DoctorSchedule::where('doctor_id', $validated['doctor_id'])
                ->where('date', $validated['date'])
                ->first();

            if (!$schedule || !$schedule->is_available) {
                return response()->json([
                    'message' => 'No schedule available for this date',
                    'available_slots' => 0,
                ]);
            }

            return response()->json([
                'doctor_id' => $doctor->id,
                'doctor_name' => $doctor->name,
                'date' => $validated['date'],
                'max_appointments' => $schedule->max_appointments,
                'booked_count' => $schedule->booked_count,
                'available_slots' => $schedule->available_slots,
                'is_available' => $schedule->is_available,
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error fetching available slots: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while fetching available slots',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Delete a schedule (Doctor or Admin only)
     * DELETE /api/doctor-schedules/{schedule}
     */
    public function destroy(DoctorSchedule $schedule)
    {
        try {
            $user = Auth::user();

            // Only doctor (for their own schedule) or admin can delete
            if ($user->role === 'doctor' && $schedule->doctor_id !== $user->id) {
                return response()->json([
                    'message' => 'Unauthorized to delete this schedule'
                ], 403);
            }

            if (!in_array($user->role, ['doctor', 'admin'])) {
                return response()->json([
                    'message' => 'Only doctors or admins can delete schedules'
                ], 403);
            }

            $schedule->delete();

            return response()->json([
                'message' => 'Schedule deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting schedule: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while deleting the schedule',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}
