<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    //
    protected $fillable = [
        'property_id',
        'tenant_id',
        'owner_id',
        'booking_type',
        'start_date',
        'end_date',
        'total_price',
        'status',

    ];

     protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];


    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    // The property owner
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public static function hasDateConflict(
    int $propertyId,
    string $startDate,
    string $endDate
): bool {
    return self::where('property_id', $propertyId)
        ->where('status', 'CONFIRMED')
        ->where(function ($query) use ($startDate, $endDate) {
            $query->whereBetween('start_date', [$startDate, $endDate])
                ->orWhereBetween('end_date', [$startDate, $endDate])
                ->orWhere(function ($q) use ($startDate, $endDate) {
                    $q->where('start_date', '<=', $startDate)
                      ->where('end_date', '>=', $endDate);
                });
        })
        ->exists();
}

public static function calculateTotalPrice(
    Property $property,
    string $bookingType,
    string $startDate,
    string $endDate
): float {
    if ($bookingType === 'NIGHTLY') {
        $days = \Carbon\Carbon::parse($startDate)
            ->diffInDays(\Carbon\Carbon::parse($endDate));

        return $days * $property->price_per_night;
    }

    if ($bookingType === 'MONTHLY') {
        $months = \Carbon\Carbon::parse($startDate)
            ->diffInMonths(\Carbon\Carbon::parse($endDate));

        return $months * $property->price_per_month;
    }

    return 0;
}


}
