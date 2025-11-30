<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use App\Models\Notification;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    /**
     * Book an appointment (Patient only)
     * POST /api/appointments
     */
    public function store(Request $request)
    {
        try {
            // Only patients can book appointments
            if (Auth::user()->role !== 'patient') {
                return response()->json(['message' => 'Only patients can book appointments'], 403);
            }

            $validated = $request->validate([
                'doctor_id' => 'required|exists:users,id',
                'datetime' => 'nullable|date|after:now', // Optional - will auto-find if not provided
                'preferred_date' => 'nullable|date|after_or_equal:today', // Preferred date (optional)
            ]);

            // Verify doctor exists and is actually a doctor
            $doctor = User::find($request->doctor_id);
            if (!$doctor) {
                return response()->json(['message' => 'Doctor not found'], 404);
            }
            
            if ($doctor->role !== 'doctor') {
                return response()->json(['message' => 'Invalid doctor. User must have doctor role'], 422);
            }

            $datetime = null;
            $autoScheduled = false;

            // If datetime is provided, use it
            if ($request->filled('datetime')) {
                try {
                    $datetime = Carbon::parse($request->datetime);
                    
                    // Validate that datetime is in the future
                    if ($datetime->isPast()) {
                        return response()->json([
                            'message' => 'Invalid datetime',
                            'error' => 'Datetime must be in the future'
                        ], 422);
                    }
                } catch (\Exception $e) {
                    return response()->json([
                        'message' => 'Invalid datetime format',
                        'error' => 'Please use format: Y-m-d H:i:s'
                    ], 422);
                }

                // Check if slot is available
                $date = $datetime->format('Y-m-d');
                $schedule = DoctorSchedule::where('doctor_id', $doctor->id)
                    ->where('date', $date)
                    ->first();

                if (!$schedule || !$schedule->is_available) {
                    // Schedule not available for this date, find next available
                    $datetime = $this->findNextAvailableSlot($doctor->id, $datetime->format('Y-m-d'));
                    $autoScheduled = true;
                } else {
                    // Check if there are available slots
                    $bookedCount = Appointment::where('doctor_id', $doctor->id)
                        ->whereDate('datetime', $date)
                        ->where('status', '!=', 'cancelled')
                        ->count();

                    if ($bookedCount >= $schedule->max_appointments) {
                        // Day is full, find next available
                        $datetime = $this->findNextAvailableSlot($doctor->id, $date);
                        $autoScheduled = true;
                    }
                }
            } else {
                // No datetime provided, find next available slot
                $startDate = $request->filled('preferred_date') 
                    ? Carbon::parse($request->preferred_date)->format('Y-m-d')
                    : Carbon::today()->format('Y-m-d');
                
                $datetime = $this->findNextAvailableSlot($doctor->id, $startDate);
                $autoScheduled = true;
            }

            if (!$datetime) {
                return response()->json([
                    'message' => 'No available appointments found. Please contact the doctor or admin.',
                ], 404);
            }

            // Create appointment
            $appointment = Appointment::create([
                'doctor_id' => $request->doctor_id,
                'patient_id' => Auth::id(),
                'datetime' => $datetime,
                'status' => 'booked',
            ]);

            $appointment->load(['doctor', 'patient']);

            // Create notification for patient
            try {
                Notification::create([
                    'user_id' => Auth::id(),
                    'title' => 'Appointment Booked Successfully',
                    'message' => "Your appointment with Dr. {$doctor->name} has been booked for {$appointment->datetime->format('Y-m-d H:i')}. Please arrive on time.",
                    'type' => 'appointment',
                ]);

                // Create notification for doctor
                Notification::create([
                    'user_id' => $doctor->id,
                    'title' => 'New Appointment',
                    'message' => "You have a new appointment with patient {$appointment->patient->name} on {$appointment->datetime->format('Y-m-d H:i')}.",
                    'type' => 'appointment',
                ]);
            } catch (\Exception $e) {
                // Log error but don't fail the appointment creation
                Log::error('Failed to create notifications: ' . $e->getMessage());
            }

            $response = [
                'message' => 'Appointment booked successfully',
                'appointment' => $appointment,
            ];

            if ($autoScheduled) {
                $response['auto_scheduled'] = true;
                $response['message'] = 'Appointment booked successfully. The system automatically found the next available slot.';
            }

            return response()->json($response, 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while booking the appointment',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get patient's appointments
     * GET /api/appointments/my
     */
    public function myAppointments()
    {
        $appointments = Appointment::where('patient_id', Auth::id())
            ->with(['doctor'])
            ->orderBy('datetime', 'desc')
            ->get();

        return response()->json($appointments);
    }

    /**
     * Get doctor's appointments (Doctor only)
     * GET /api/appointments/doctor
     */
    public function doctorAppointments()
    {
        // Only doctors can view their appointments
        if (Auth::user()->role !== 'doctor') {
            return response()->json(['message' => 'Only doctors can view doctor appointments'], 403);
        }

        $appointments = Appointment::where('doctor_id', Auth::id())
            ->with(['patient'])
            ->orderBy('datetime', 'desc')
            ->get();

        return response()->json($appointments);
    }

    /**
     * Find the next available appointment slot for a doctor
     * @param int $doctorId
     * @param string $startDate (Y-m-d format)
     * @return Carbon|null
     */
    private function findNextAvailableSlot(int $doctorId, string $startDate): ?Carbon
    {
        $currentDate = Carbon::parse($startDate);
        $maxDaysToSearch = 30; // Search up to 30 days ahead
        $daysSearched = 0;

        while ($daysSearched < $maxDaysToSearch) {
            $dateString = $currentDate->format('Y-m-d');

            // Get or create default schedule for this date
            $schedule = DoctorSchedule::where('doctor_id', $doctorId)
                ->where('date', $dateString)
                ->first();

            // If no schedule exists, create a default one
            if (!$schedule) {
                $schedule = DoctorSchedule::create([
                    'doctor_id' => $doctorId,
                    'date' => $dateString,
                    'max_appointments' => 10, // Default: 10 appointments per day
                    'start_time' => '09:00:00',
                    'end_time' => '17:00:00',
                    'appointment_duration' => 30,
                    'is_available' => true,
                ]);
            }

            // Check if schedule is available
            if (!$schedule->is_available) {
                $currentDate->addDay();
                $daysSearched++;
                continue;
            }

            // Count booked appointments for this date
            $bookedCount = Appointment::where('doctor_id', $doctorId)
                ->whereDate('datetime', $dateString)
                ->where('status', '!=', 'cancelled')
                ->count();

            // Check if there are available slots
            if ($bookedCount < $schedule->max_appointments) {
                // Find the next available time slot
                $startTime = Carbon::parse($dateString . ' ' . $schedule->start_time);
                $endTime = Carbon::parse($dateString . ' ' . $schedule->end_time);
                $duration = $schedule->appointment_duration;

                // Get all booked times for this date
                $bookedTimes = Appointment::where('doctor_id', $doctorId)
                    ->whereDate('datetime', $dateString)
                    ->where('status', '!=', 'cancelled')
                    ->orderBy('datetime', 'asc')
                    ->pluck('datetime')
                    ->map(function ($dt) {
                        return Carbon::parse($dt);
                    })
                    ->toArray();

                // Try to find an available slot
                $currentTime = $startTime->copy();
                while ($currentTime->copy()->addMinutes($duration)->lte($endTime)) {
                    $slotEnd = $currentTime->copy()->addMinutes($duration);
                    
                    // Check if this slot conflicts with any booked appointment
                    $conflict = false;
                    foreach ($bookedTimes as $bookedTime) {
                        $bookedEnd = $bookedTime->copy()->addMinutes($duration);
                        if ($currentTime->lt($bookedEnd) && $slotEnd->gt($bookedTime)) {
                            $conflict = true;
                            break;
                        }
                    }

                    if (!$conflict) {
                        // Found an available slot
                        return $currentTime;
                    }

                    $currentTime->addMinutes($duration);
                }

                // No available slot found in this day, try next day
                $currentDate->addDay();
                $daysSearched++;
            } else {
                // Day is full, try next day
                $currentDate->addDay();
                $daysSearched++;
            }
        }

        // No available slot found within the search period
        return null;
    }
}
