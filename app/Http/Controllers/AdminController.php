<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Property;
use Illuminate\Support\Facades\Gate;

class AdminController extends Controller
{
    //

    public function dashboard(){

        $owners = User::where('role', 'owner')->get();
        $agents = User::where('role', 'agent')->get();
        
        return view('admin.dashboard', compact('owners', 'agents'));
    }

    public function approveOwner(User $user){
        

        $user->update(['is_verified' => true]);


        return back()->with('success', 'Owner approved.');
    }

    public function approveProperty(Property $property)
{
    $property->update(['status' => 'approved']);
    return back()->with('success', 'Property approved successfully.');
}

public function rejectProperty(Property $property)
{
    $property->update(['status' => 'rejected']);
    return back()->with('success', 'Property rejected successfully.');
}


    public function pendingProperties()
{
    $properties = Property::where('status', 'pending')->get();

    return view('admin.pending-properties', compact('properties'));
}


}
