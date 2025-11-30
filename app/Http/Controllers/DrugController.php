<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\DrugReservation;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class DrugController extends Controller
{
    
    public function index()
    {
        try {
            $drugs = Drug::orderBy('name')->get();
            return response()->json($drugs);
        } catch (\Exception $e) {
            Log::error('Error fetching drugs: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while fetching drugs',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Display a specific drug
     * GET /api/drugs/{drug}
     */
    public function show(Drug $drug)
    {
        try {
            $drug->load('prescriptionItems');
            return response()->json($drug);
        } catch (\Exception $e) {
            Log::error('Error fetching drug: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while fetching the drug',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Create a new drug (Pharmacist or Admin only)
     * POST /api/drugs
     */
    public function store(Request $request)
    {
        try {
            // Only pharmacist or admin can create drugs
            $user = Auth::user();
            if (!in_array($user->role, ['pharmacist', 'admin'])) {
                return response()->json([
                    'message' => 'Only pharmacists or admins can create drugs'
                ], 403);
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:drugs,name',
                'stock' => 'required|integer|min:0',
                'description' => 'nullable|string|max:1000',
            ]);

            $drug = Drug::create($validated);

            return response()->json([
                'message' => 'Drug created successfully',
                'drug' => $drug
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error creating drug: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while creating the drug',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Update a drug (Pharmacist or Admin only)
     * PUT /api/drugs/{drug}
     */
    public function update(Request $request, Drug $drug)
    {
        try {
            // Only pharmacist or admin can update drugs
            $user = Auth::user();
            if (!in_array($user->role, ['pharmacist', 'admin'])) {
                return response()->json([
                    'message' => 'Only pharmacists or admins can update drugs'
                ], 403);
            }

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255|unique:drugs,name,' . $drug->id,
                'stock' => 'sometimes|required|integer|min:0',
                'add_stock' => 'sometimes|integer|min:1', // Add stock instead of setting it
                'description' => 'nullable|string|max:1000',
            ]);

            $oldStock = $drug->stock;
            $stockAdded = 0;
            $fulfilledReservations = [];

            // Handle stock addition with FIFO distribution
            if ($request->has('add_stock')) {
                $stockToAdd = (int) $validated['add_stock'];
                $stockAdded = $stockToAdd;

                // First, update the drug stock
                $drug->stock = $drug->stock + $stockToAdd;
                $drug->save();

                // Then distribute to pending reservations (FIFO)
                $fulfilledReservations = $this->fulfillReservations($drug, $stockToAdd);
                
                // Update other fields if provided
                if (isset($validated['name'])) {
                    $drug->name = $validated['name'];
                }
                if (isset($validated['description'])) {
                    $drug->description = $validated['description'];
                }
                $drug->save();
            } else {
                // Regular update
                if (isset($validated['stock'])) {
                    $stockAdded = $validated['stock'] - $oldStock;
                }
                
                $drug->update($validated);
                
                // If stock increased, distribute to pending reservations (FIFO)
                if ($stockAdded > 0) {
                    $fulfilledReservations = $this->fulfillReservations($drug, $stockAdded);
                }
            }

            $response = [
                'message' => 'Drug updated successfully',
                'drug' => $drug->fresh()
            ];

            if ($stockAdded > 0) {
                $response['stock_added'] = $stockAdded;
                $response['fulfilled_reservations'] = $fulfilledReservations ?? [];
            }

            return response()->json($response);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating drug: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while updating the drug',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Delete a drug (Admin only)
     * DELETE /api/drugs/{drug}
     */
    public function destroy(Drug $drug)
    {
        try {
            // Only admin can delete drugs
            $user = Auth::user();
            if ($user->role !== 'admin') {
                return response()->json([
                    'message' => 'Only admins can delete drugs'
                ], 403);
            }

            // Check if drug is used in any prescription items
            if ($drug->prescriptionItems()->count() > 0) {
                return response()->json([
                    'message' => 'Cannot delete drug. It is used in prescription items.',
                    'prescription_items_count' => $drug->prescriptionItems()->count()
                ], 422);
            }

            $drug->delete();

            return response()->json([
                'message' => 'Drug deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting drug: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while deleting the drug',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Fulfill pending reservations using FIFO (First In First Out)
     * @param Drug $drug
     * @param int $availableStock
     * @return array
     */
    private function fulfillReservations(Drug $drug, int $availableStock): array
    {
        $fulfilledReservations = [];
        $totalDistributed = 0;

        // Get pending reservations ordered by priority (FIFO)
        $pendingReservations = DrugReservation::where('drug_id', $drug->id)
            ->where('status', 'pending')
            ->orderBy('priority', 'asc')
            ->orderBy('created_at', 'asc')
            ->with(['patient', 'drug'])
            ->get();

        $remainingStock = $availableStock;

        foreach ($pendingReservations as $reservation) {
            if ($remainingStock <= 0) {
                break;
            }

            $quantityNeeded = $reservation->quantity;
            $quantityToFulfill = min($quantityNeeded, $remainingStock);

            // Update reservation status
            if ($quantityToFulfill >= $quantityNeeded) {
                // Fully fulfilled
                $reservation->status = 'fulfilled';
                $reservation->save();

                // Decrease drug stock
                $totalDistributed += $quantityNeeded;

                // Notify patient
                try {
                    Notification::create([
                        'user_id' => $reservation->patient_id,
                        'title' => 'Your Drug Reservation is Ready',
                        'message' => "Your reserved drug ({$quantityNeeded} units of {$drug->name}) is now available at the pharmacy. Please visit to collect it.",
                        'type' => 'pharmacy',
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to create patient notification: ' . $e->getMessage());
                }

                $fulfilledReservations[] = [
                    'reservation_id' => $reservation->id,
                    'patient' => $reservation->patient->name,
                    'quantity' => $quantityNeeded,
                    'status' => 'fully_fulfilled',
                ];

                $remainingStock -= $quantityNeeded;
            } else {
                // Partially fulfilled - update quantity
                $reservation->quantity -= $quantityToFulfill;
                $reservation->save();

                // Decrease drug stock
                $totalDistributed += $quantityToFulfill;

                // Create a new fulfilled reservation record
                DrugReservation::create([
                    'patient_id' => $reservation->patient_id,
                    'drug_id' => $reservation->drug_id,
                    'quantity' => $quantityToFulfill,
                    'status' => 'fulfilled',
                    'priority' => $reservation->priority,
                    'notes' => $reservation->notes,
                ]);

                // Notify patient about partial fulfillment
                try {
                    Notification::create([
                        'user_id' => $reservation->patient_id,
                        'title' => 'Partial Drug Reservation Ready',
                        'message' => "Your reserved drug ({$drug->name}): {$quantityToFulfill} units are now available (out of {$quantityNeeded} requested). Please visit the pharmacy to collect the available portion.",
                        'type' => 'pharmacy',
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to create patient notification: ' . $e->getMessage());
                }

                $fulfilledReservations[] = [
                    'reservation_id' => $reservation->id,
                    'patient' => $reservation->patient->name,
                    'quantity' => $quantityToFulfill,
                    'status' => 'partially_fulfilled',
                    'remaining' => $reservation->quantity,
                ];

                $remainingStock = 0;
            }
        }

        // Update drug stock after distribution
        if ($totalDistributed > 0) {
            $drug->stock = max(0, $drug->stock - $totalDistributed);
            $drug->save();
        }

        return $fulfilledReservations;
    }
}
