<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    //
    protected $fillable =[
        'user_id',
        'business_name',
        'phone',
        'address',
        'license_number',
        'nida_number',
        'operating_area',
        'approved',
        'lipa_number'

    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    
}
