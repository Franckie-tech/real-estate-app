<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Property;
use App\Models\Agent;

class ProfileController extends Controller
{
    /**
     * Show the user profile/dashboard
     */
    public function show()
    {
        $user = Auth::user();
        
        // Get properties if user is an owner
        $properties = Property::where('owner_id', $user->id)->get();
        
        // Get agent info if user is an agent
        $agent = Agent::where('user_id', $user->id)->first();
        
        // Count statistics
        $stats = [
            'total_properties' => $properties->count(),
            'approved_properties' => $properties->where('status', 'approved')->count(),
            'pending_properties' => $properties->where('status', 'pending')->count(),
        ];
        
        return view('profile.show', compact('user', 'properties', 'agent', 'stats'));
    }
    
    /**
     * Show edit profile form
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }
    
    /**
     * Update profile information
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);
        
        $user->update($validated);
        
        return redirect()->route('profile.show')
            ->with('success', 'Profile updated successfully!');
    }
    
    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);
        
        $user = Auth::user();
        
        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }
        
        // Update password
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);
        
        return back()->with('success', 'Password updated successfully!');
    }
}