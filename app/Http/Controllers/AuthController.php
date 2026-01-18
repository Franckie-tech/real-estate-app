<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use League\Config\Exception\ValidationException;

class AuthController extends Controller
{
    //
    public function showLogin(){
        return view('auth.login');
    }

    public function showRegister(){
        return view('auth.register');
    }

    public function register(Request $request){
    $validated = $request->validate([
        'name'=>'required|string|max:255',
        'email'=> 'required|string|unique:users',
        'phone_number' => 'required|string|max:20',
        'password'=> 'required|confirmed|min:8'
    ]);

    // Hash the password before creating the user
    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'phone_number' => $validated['phone_number'],
        'password' => Hash::make($validated['password']), // ← HASH IT!
    ]);

    Auth::login($user);

    return redirect()->route('show.login')->with('success','User registered successfully.');
}
    public function login(Request $request){
        $validated = $request->validate([
            'email'=>'required|email',
            'password'=> 'required'
        ]);

        if(Auth::attempt($validated)){
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('success','You have logged in successfully');
        }

          return redirect()->back()
        ->withErrors([
            'credentials'=> 'Sorry, wrong credentials',
        ])
        ->withInput();
      
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('show.login')->with('success','You have logged out successfully');


    }

}
