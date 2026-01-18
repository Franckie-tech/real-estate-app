<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    //

    public function index(){

        $user = Auth::user();
        return view('dashboard', compact('user'));
    }


    public function selectRole(Request $request){
        $request->validate([
            'role'=>'required|in:user,agent,owner'
        ]);

        $user = Auth::user();
        $user->role = $request->role;
        $user->save();
        return match($user->role){
            'agent' => redirect()->route('agent.index'),
            'owner' => redirect()->route('owner.index'),
            'user'=> redirect()->route('properties.index'),
            default => dd('Role not recognized:' .$user->role ),
        };
    }
}
