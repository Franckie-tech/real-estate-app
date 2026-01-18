<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class PropertyBrowseContoller extends Controller
{
   public function index(Request $request)
{
    $query = Property::where('status', 'approved')
        ->with(['images', 'owner']); // Add this to load images and owner

    // Filter by purpose
    if ($request->filled('purpose')) {
        $query->where('purpose', $request->purpose);
    }

    // Filter by property type
    if ($request->filled('property_type')) {
        $query->where('property_type', $request->property_type);
    }

    // Filter by location
    if ($request->filled('location')) {
        $query->where('location', 'like', '%' . $request->location . '%');
    }

    // Filter by price range
    if ($request->filled('min_price')) {
        $query->where('price', '>=', $request->min_price);
    }
    if ($request->filled('max_price')) {
        $query->where('price', '<=', $request->max_price);
    }

    // Filter by bedrooms
    if ($request->filled('bedrooms')) {
        $query->where('bedrooms', '>=', $request->bedrooms);
    }

    $properties = $query->paginate(12);

    return view('properties.index', compact('properties'));
}
   public function show(Property $property)
{
    // Ensure only approved properties are viewable
    if ($property->status !== 'approved') {
        abort(404);
    }

    // Eager load the owner and images relationships
    $property->load(['owner', 'images']);

    return view('properties.show', compact('property'));
}
}