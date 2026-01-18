<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Property;
use App\Models\User;

class OwnerController extends Controller
{
    public function index(){
        return view('owner.index');
    }

    public function showRegisterForm(){
        // Check if user is already an owner
        if(Auth::user()->role === 'owner'){
            return redirect()->route('owner.index')
                ->with('success', 'You are already registered as an owner.');
        }
        
        return view('owner.register');
    }

    public function store(Request $request){
        $request->validate([
            'confirm_ownership' => 'required|accepted',  
        ]);

        $user = Auth::user();
        
        if($user->role === 'owner'){
            return redirect()->route('owner.index')
                ->with('success', 'You are already an owner.');
        }

        $user->update([
            'role' => 'owner', // Fixed: removed extra space
        ]);

        return redirect()->route('owner.index')
            ->with('success', 'You are now registered as a property owner!');
    }

    public function storeProperty(Request $request){
        $user = Auth::user();

        if($user->role !== 'owner'){
            abort(403, 'Only owners can register properties.');
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'property_type' => 'required|string',
            'purpose' => 'required|string',
            'price' => 'nullable|numeric',
            'location' => 'required|string',
            'area_sq_m' => 'nullable|integer',
        ]);

        $property = Property::create([
            'owner_id' => $user->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'property_type' => $data['property_type'],
            'purpose' => $data['purpose'],
            'price' => $data['price'],
            'location' => $data['location'],
            'area_sq_m' => $data['area_sq_m'],
        ]);

        return redirect()->route('owner.index')
            ->with('success', 'Property created successfully!');
    }
}