<?php

namespace App\Models;
use App\Models\PropertyImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\Booking;

class Property extends Model
{
    //
    protected $fillable = [
        'owner_id',
        'title',
        'description',
        'property_type',
        'purpose',
        'price',
        'location',
        'area_sq_m',
       'price_per_night',
       'price_per_month',
       'booking_type',
       'is_published',
       'status',
    ];

    public function owner(){
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function images()
{
    return $this->hasMany(PropertyImage::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}

public function bookings()
{
    return $this->hasMany(Booking::class);
}
 
public function visits()
{
    return $this->hasMany(Visit::class);
}


    
}


