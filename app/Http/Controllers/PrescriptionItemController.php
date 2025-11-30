<?php

namespace App\Http\Controllers;

use App\Models\PrescriptionItem;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PrescriptionItemController extends Controller
{
    /**
     * Mark prescription item as available and decrease stock
     * PATCH /api/prescription-items/{prescriptionItem}
     */
    public function markAvailable(PrescriptionItem $prescriptionItem)
    {
        try {
            // Only pharmacists can mark items as available
            if (Auth::user()->role !== 'pharmacist') {
                return response()->json(['message' => 'Only pharmacists can mark items as available'], 403);
            }

            // Check if already available
            if ($prescriptionItem->is_available) {
                return response()->json(['message' => 'Item is already marked as available'], 422);
            }

            $drug = $prescriptionItem->drug;
            if (!$drug) {
                return response()->json(['message' => 'Drug not found for this prescription item'], 404);
            }

            $quantity = (int) $prescriptionItem->quantity;
            $stock = (int) $drug->stock;

            // Check if stock is sufficient
            if ($stock < $quantity) {
                return response()->json([
                    'message' => 'Insufficient stock',
                    'available_stock' => $stock,
                    'required' => $quantity,
                ], 422);
            }

            DB::transaction(function () use ($prescriptionItem, $drug, $quantity) {
                // Update item as available
                $prescriptionItem->is_available = true;
                $prescriptionItem->expected_date = null;
                $prescriptionItem->save();

                // Decrease stock (with safety check)
                $newStock = max(0, $drug->stock - $quantity);
                $drug->stock = $newStock;
                $drug->save();

                // Get prescription and patient
                $prescription = $prescriptionItem->prescription;
                if ($prescription) {
                    $patient = $prescription->patient;
                    if ($patient) {
                        // Create notification for patient
                        try {
                            Notification::create([
                                'user_id' => $patient->id,
                                'title' => 'Prescription Drug Available',
                                'message' => "The drug {$drug->name} from your prescription is now available at the pharmacy. Please visit to collect it.",
                                'type' => 'prescription',
                            ]);
                        } catch (\Exception $e) {
                            Log::error('Failed to create notification: ' . $e->getMessage());
                        }
                    }
                }
            });

            $prescriptionItem->load(['drug', 'prescription.patient']);

            return response()->json([
                'message' => 'Item marked as available and stock decreased',
                'item' => $prescriptionItem,
                'drug_stock' => $drug->fresh()->stock,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while marking the item as available',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}
