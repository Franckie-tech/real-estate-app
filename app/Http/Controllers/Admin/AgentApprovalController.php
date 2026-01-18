<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agent;

class AgentApprovalController extends Controller
{
    //
    public function index(){
        $agents = Agent::with('user')->get();
        return view('admin.agents', compact('agents'));
    }

    public function approve(Agent $agent){
    $agent->approved = true;
    $agent->save();

    return redirect()->route('admin.agents')->with('success', 'Agent approved successfully!');
}

public function reject(Agent $agent){
    $agent->approved = false;
    $agent->save();

    return redirect()->route('admin.agents')->with('success', 'Agent rejected successfully!');
}
}
