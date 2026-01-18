<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visit;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class VisitController extends Controller
{
    /**
     * Buyer schedules a visit (FROM PROPERTY INDEX PAGE)
     */
    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'visit_date' => 'required|date|after_or_equal:today',
            'visit_time' => 'nullable|date_format:H:i',
            'message' => 'nullable|string|max:500'
        ]);

        $property = Property::findOrFail($validated['property_id']);

        // Check if user is trying to visit their own property
        if ($property->owner_id === Auth::id()) {
            return redirect()->back()
                ->with('error', 'You cannot schedule a visit to your own property.');
        }

        // Check if user already has a pending visit for this property
        $existingVisit = Visit::where('property_id', $validated['property_id'])
            ->where('buyer_id', Auth::id())
            ->where('status', 'PENDING')
            ->first();

        if ($existingVisit) {
            return redirect()->back()
                ->with('error', 'You already have a pending visit request for this property.');
        }

        // Create the visit
        $visit = Visit::create([
            'property_id' => $validated['property_id'],
            'buyer_id' => Auth::id(),
            'visit_date' => $validated['visit_date'],
            'visit_time' => $validated['visit_time'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'PENDING'
        ]);

        return redirect()->back()
            ->with('success', 'Visit request sent successfully! The owner will review your request.');
    }

    /**
     * Owner views ALL visit requests for ALL their properties (DASHBOARD)
     */
    public function index()
    {
        // Get all properties owned by the current user
        $propertyIds = Property::where('owner_id', Auth::id())->pluck('id');

        // Get all visits for those properties
        $allVisits = Visit::whereIn('property_id', $propertyIds)
            ->with(['property', 'buyer'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Separate by status
        $pendingVisits = $allVisits->where('status', 'PENDING');
        $confirmedVisits = $allVisits->where('status', 'CONFIRMED');
        $cancelledVisits = $allVisits->where('status', 'CANCELLED');

        // Counts for badges
        $pendingCount = $pendingVisits->count();
        $confirmedCount = $confirmedVisits->count();
        $cancelledCount = $cancelledVisits->count();
        $totalCount = $allVisits->count();

        // ADD THIS LINE - for compatibility if your view uses $visits
        $visits = $allVisits;

        return view('visits.index', compact(
            'visits',           // ADDED
            'allVisits',
            'pendingVisits',
            'confirmedVisits',
            'cancelledVisits',
            'pendingCount',
            'confirmedCount',
            'cancelledCount',
            'totalCount'
        ));
    }

    /**
     * Owner views visits for a SPECIFIC property (KEPT YOUR ORIGINAL METHOD)
     */
    public function show(Property $property)
    {
        // Only owner can view
        if ($property->owner_id !== Auth::id()) {
            abort(403, 'You do not have permission to view visits for this property.');
        }

        $visits = $property->visits()->with('buyer')->orderBy('created_at', 'desc')->get();

        return view('properties.visits', compact('property', 'visits'));
    }

    /**
     * Owner confirms or cancels a visit
     */
    public function updateStatus(Visit $visit, $status)
    {
        // Validate status
        if (!in_array($status, ['CONFIRMED', 'CANCELLED'])) {
            return redirect()->back()->with('error', 'Invalid status.');
        }

        // Check if the authenticated user owns the property
        if ($visit->property->owner_id !== Auth::id()) {
            abort(403, 'You do not have permission to update this visit.');
        }

        // Update the status
        $visit->status = $status;
        $visit->save();

        $message = $status === 'CONFIRMED' 
            ? 'Visit confirmed successfully!' 
            : 'Visit request declined.';

        return redirect()->back()->with('success', $message);
    }

    /**
     * Buyer views THEIR OWN visit requests (MY VISITS PAGE)
     */
    public function myVisits()
    {
        $visits = Visit::where('buyer_id', Auth::id())
            ->with(['property', 'property.owner', 'property.images'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('visits.my-visits', compact('visits'));
    }

    /**
     * Buyer cancels their own visit request
     */
    public function cancel(Visit $visit)
    {
        // Check if the authenticated user is the buyer
        if ($visit->buyer_id !== Auth::id()) {
            return redirect()->back()
                ->with('error', 'You do not have permission to cancel this visit.');
        }

        // Only allow cancellation if status is PENDING or CONFIRMED
        if (!in_array($visit->status, ['PENDING', 'CONFIRMED'])) {
            return redirect()->back()
                ->with('error', 'This visit cannot be cancelled.');
        }

        $visit->status = 'CANCELLED';
        $visit->save();

        return redirect()->back()
            ->with('success', 'Visit cancelled successfully.');
    }
}