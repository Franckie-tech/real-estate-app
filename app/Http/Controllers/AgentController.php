<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agent;
use Illuminate\Support\Facades\Auth;


class AgentController extends Controller
{
    //
    public function index(){
        return view('agent.index');
    }

    public function showRegisterForm(){
        return view('agent.register');
    }

    public function store(Request $request){
        //

        $request->validate([
            'business_name' => 'required|string',
            'phone' => 'required|string',
            'address' => 'required|string',
            'license_number' => 'required|string',
            'nida_number' => 'required|string',
            'operating_area' => 'required|string',
            'lipa_number' => 'required|string',
        ]);

        Agent::create([
            'user_id' => auth::id(),
            'business_name' => $request->business_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'license_number' => $request->license_number,
            'nida_number' => $request->nida_number,
            'operating_area' => $request->operating_area,
            'lipa_number' => $request->lipa_number,
            'approved' => false,
        ]);

        return redirect()->route('agent.index')->with('success','Agent registration submitted, await approval.');
    }

}
