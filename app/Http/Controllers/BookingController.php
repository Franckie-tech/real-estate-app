<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Tenant creates a booking request
    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $property = Property::findOrFail($request->property_id);

        // Check for conflicts
        if (Booking::hasDateConflict($property->id, $request->start_date, $request->end_date)) {
            return response()->json([
                'message' => 'This property is already booked for the selected dates.'
            ], 422);
        }

        $totalPrice = Booking::calculateTotalPrice(
            $property,
            $property->booking_type,
            $request->start_date,
            $request->end_date
        );

        $booking = Booking::create([
            'property_id' => $property->id,
            'tenant_id' => Auth::id(),
            'owner_id' => $property->owner_id,
            'booking_type' => $property->booking_type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_price' => $totalPrice,
            'status' => 'PENDING',
        ]);

        return response()->json([
            'message' => 'Booking request created successfully.',
            'booking' => $booking
        ]);
    }

    // Owner approves a booking
    public function approve($id)
    {
        $booking = Booking::findOrFail($id);

        // Only the property owner can approve
        if ($booking->owner_id != Auth::id()) {
            return response()->json(['message' => 'Access denied.'], 403);
        }

        $booking->status = 'CONFIRMED';
        $booking->save();

        return response()->json([
            'message' => 'Booking approved successfully.',
            'booking' => $booking
        ]);
    }

    // Owner rejects a booking
    public function reject($id)
    {
        $booking = Booking::findOrFail($id);

        // Only the property owner can reject
        if ($booking->owner_id != Auth::id()) {
            return response()->json(['message' => 'Access denied.'], 403);
        }

        $booking->status = 'REJECTED';
        $booking->save();

        return response()->json([
            'message' => 'Booking rejected successfully.',
            'booking' => $booking
        ]);
    }
}
