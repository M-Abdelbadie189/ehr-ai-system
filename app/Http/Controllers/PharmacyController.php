<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Drug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacyController extends Controller
{
    /**
     * Add items to a prescription (Pharmacist only)
     * POST /api/prescriptions/{prescription}/items
     */
    public function addItems(Request $request, Prescription $prescription)
    {
        try {
            // Only pharmacists can add items
            if (Auth::user()->role !== 'pharmacist') {
                return response()->json(['message' => 'Only pharmacists can add prescription items'], 403);
            }

            $validated = $request->validate([
                'items' => 'required|array|min:1',
                'items.*.drug_id' => 'required|exists:drugs,id',
                'items.*.quantity' => 'required|integer|min:1|max:1000',
                'items.*.expected_date' => 'nullable|date|after:today',
            ]);

            $createdItems = [];

            foreach ($request->items as $index => $itemData) {
                try {
                    $drug = Drug::find($itemData['drug_id']);
                    if (!$drug) {
                        return response()->json([
                            'message' => "Drug not found at index {$index}",
                            'drug_id' => $itemData['drug_id']
                        ], 404);
                    }

                    $quantity = (int) $itemData['quantity'];
                    $stock = (int) $drug->stock;

                    // Check if drug is available in stock
                    $isAvailable = $stock >= $quantity;
                    $expectedDate = null;

                    if (!$isAvailable) {
                        // If not available, expected_date is required
                        if (!isset($itemData['expected_date']) || empty($itemData['expected_date'])) {
                            return response()->json([
                                'message' => 'expected_date is required when drug is not available',
                                'drug_id' => $drug->id,
                                'drug_name' => $drug->name,
                                'available_stock' => $stock,
                                'required_quantity' => $quantity,
                            ], 422);
                        }
                        $expectedDate = $itemData['expected_date'];
                    }

                    $prescriptionItem = PrescriptionItem::create([
                        'prescription_id' => $prescription->id,
                        'drug_id' => $drug->id,
                        'quantity' => $quantity,
                        'is_available' => $isAvailable,
                        'expected_date' => $expectedDate,
                    ]);

                    $prescriptionItem->load('drug');
                    $createdItems[] = $prescriptionItem;
                } catch (\Exception $e) {
                    return response()->json([
                        'message' => "Error processing item at index {$index}",
                        'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
                    ], 500);
                }
            }

            // Update prescription status to in_progress
            $prescription->status = 'in_progress';
            $prescription->save();

            return response()->json([
                'message' => 'Prescription items added successfully',
                'items' => $createdItems,
                'prescription' => $prescription->load(['patient', 'doctor', 'items.drug']),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while adding prescription items',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}
