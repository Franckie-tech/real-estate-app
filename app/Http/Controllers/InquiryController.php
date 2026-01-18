<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    //
    public function store(Request $request){
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'message' => 'required|string|min:5',
        ]);

        $data['user_id'] = Auth::id(); // currently logged-in user

        Inquiry::create($data);

        return back()->with('success', 'Inquiry sent successfully!');
    }
}
