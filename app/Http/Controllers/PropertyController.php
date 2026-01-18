<?php

namespace App\Http\Controllers;
use App\Models\PropertyImage;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
class PropertyController extends Controller
{
    public function create()
    {
        Gate::authorize('create', Property::class);

        return view('properties.create');
    }

    public function store(Request $request)
{
    if (!Auth::check()) {
        abort(403);
    }

    $user = Auth::user();

    if (!in_array($user->role, ['owner', 'agent'])) {
        abort(403, 'Only owners or agents can create properties');
    }

    $data = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'property_type' => 'required|string',
        'purpose' => 'required|string',
        'price' => 'nullable|numeric',
        'location' => 'required|string',
        'area_sq_m' => 'nullable|integer',
        'bedrooms' => 'nullable|integer',
        'bathrooms' => 'nullable|integer',
        'images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Add owner_id to the data array
    $data['owner_id'] = Auth::id();
            
    // Create property with the data including owner_id
    $property = Property::create($data);

    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $path = $image->store('property_images', 'public');

            PropertyImage::create([
                'property_id' => $property->id,
                'image_path' => $path,
            ]);
        }
    }

    return redirect()->route('dashboard')
        ->with('success', 'Property created successfully');
}



    public function edit(Property $property)
    {
        Gate::authorize('update', $property);

        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        Gate::authorize('update', $property);

        $data = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'property_type' => 'required',
            'purpose' => 'required',
            'price' => 'nullable|numeric',
            'location' => 'required',
            'area_sq_m' => 'nullable|integer',
        ]);

        $property->update($data);

        return redirect()->route('dashboard')
            ->with('success', 'Property updated');
    }
}
