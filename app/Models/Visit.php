<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'property_id',
        'buyer_id',
        'visit_date',
        'visit_time',
        'message',
        'status'
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'visit_date' => 'date',
        'visit_time' => 'datetime:H:i',
    ];

    /**
     * Get the property that this visit is for.
     */
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * Get the buyer (user) who requested this visit.
     */
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    /**
     * Scope to filter pending visits.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'PENDING');
    }

    /**
     * Scope to filter confirmed visits.
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'CONFIRMED');
    }

    /**
     * Scope to filter cancelled visits.
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', 'CANCELLED');
    }
}