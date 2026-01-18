<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class UserManagementController extends Controller
{
    /**
     * Display all users
     */
    public function index()
    {
        // Get all users
        $users = User::orderBy('created_at', 'desc')->get();
        
        return view('admin.users', compact('users'));
    }

    /**
     * Reset a user's password to default
     */
    public function resetPassword(User $user)
    {
        // Set a default password (user will need to change it)
        $defaultPassword = 'Password123!';
        
        $user->update([
            'password' => Hash::make($defaultPassword)
        ]);
        
        return back()->with('success', "Password reset for {$user->name}. New password: {$defaultPassword}");
    }

    /**
     * Delete a user
     */
   

public function destroy(User $user)
{
    $currentUserId = Auth::id();

    if ($user->id === $currentUserId) {
        return back()->with('error', 'You cannot delete your own account!');
    }

    $userName = $user->name;
    $user->delete();

    return back()->with('success', "User {$userName} has been deleted successfully.");
}


    /**
     * Emergency: Reset ALL user passwords (use with caution!)
     */
    public function resetAllPasswords()
    {
        $defaultPassword = 'Password123!';
        
        User::query()->update([
            'password' => Hash::make($defaultPassword)
        ]);
        
        return back()->with('success', "All passwords reset to: {$defaultPassword}");
    }
}