<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrescriptionController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'doctor') {
            $prescriptions = Prescription::where('doctor_id', $user->id)
                ->with(['patient', 'items'])
                ->get();
        } else {
            $prescriptions = Prescription::where('patient_id', $user->id)
                ->with(['doctor', 'items'])
                ->get();
        }

        return response()->json($prescriptions);
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();

            // Only doctors can create prescriptions
            if ($user->role !== 'doctor') {
                return response()->json(['message' => 'Only doctors can create prescriptions'], 403);
            }
            
            $validated = $request->validate([
                'patient_id' => 'required|exists:users,id',
                'image'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'notes'      => 'nullable|string|max:1000',
            ]);

            // Warn about ignored fields
            $warnings = [];
            if ($request->has('doctor_id')) {
                $warnings[] = 'doctor_id is ignored. It is automatically set from the authenticated user.';
            }
            if ($request->has('image_path')) {
                $warnings[] = 'image_path is ignored. Use "image" field to upload a file instead.';
            }
            if ($request->has('status')) {
                $warnings[] = 'status is ignored. It is automatically set to "new".';
            }

            // Verify patient exists and is actually a patient
            $patient = User::find($request->patient_id);
            if (!$patient) {
                return response()->json(['message' => 'Patient not found'], 404);
            }
            
            if ($patient->role !== 'patient') {
                return response()->json(['message' => 'Invalid patient. User must have patient role'], 422);
            }

            $imagePath = null;

            if ($request->hasFile('image')) {
                try {
                    $imagePath = $request->file('image')->store('prescriptions', 'public');
                } catch (\Exception $e) {
                    return response()->json([
                        'message' => 'Failed to upload image',
                        'error' => $e->getMessage()
                    ], 500);
                }
            }

            $prescription = Prescription::create([
                'patient_id' => $request->patient_id,
                'doctor_id'  => $user->id, 
                'image_path' => $imagePath,
                'notes'      => $request->notes ?? null,
                'status'     => 'new',
            ]);

            $prescription->load(['patient', 'doctor']);

            $response = [
                'message' => 'Prescription created successfully',
                'prescription' => $prescription,
            ];

            if (!empty($warnings)) {
                $response['warnings'] = $warnings;
            }

            return response()->json($response, 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while creating the prescription',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    public function show(Prescription $prescription)
    {
        $user = Auth::user();

        // Only doctor who created it or patient can view
        if ($user->role !== 'admin' && 
            $prescription->doctor_id !== $user->id && 
            $prescription->patient_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $prescription->load(['patient', 'doctor', 'items']);

        return response()->json($prescription);
    }

    public function update(Request $request, Prescription $prescription)
    {
        try {
            $user = Auth::user();

            // Only doctor who created it can update
            if ($user->role !== 'admin' && $prescription->doctor_id !== $user->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            $validated = $request->validate([
                'status' => 'nullable|in:new,in_progress,completed',
                'notes'  => 'nullable|string|max:1000',
            ]);

            if ($request->has('status')) {
                $prescription->status = $request->status;
            }

            if ($request->has('notes')) {
                $prescription->notes = $request->notes;
            }

            $prescription->save();
            $prescription->load(['patient', 'doctor', 'items']);

            return response()->json($prescription);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while updating the prescription',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    public function destroy(Prescription $prescription)
    {
        $user = Auth::user();

        // Only doctor who created it can delete
        if ($user->role !== 'admin' && $prescription->doctor_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $prescription->delete();

        return response()->json(['message' => 'Prescription deleted']);
    }
}
