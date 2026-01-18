<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Property;
use App\Models\Agent;
use App\Models\Booking;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'password',
        'role',
    ];

    public function isUser(): bool {
        return $this->role === 'user';
    }

    public function isAgent(): bool {
        return $this->role === 'agent';
    }

    public function isOwner(): bool {
        return $this->role === 'owner';
    }

    public function agent(){
        return $this->hasOne(Agent::class);
    }

    public function ownedProperties(){
        return $this->hasMany(Property::class, 'owner_id');
    }

    public function properties()
{
    return $this->hasMany(Property::class);
}

// Bookings made by the user (tenant)
public function bookings()
{
    return $this->hasMany(Booking::class, 'tenant_id');
}

// Bookings received for user's properties (owner)
public function receivedBookings()
{
    return $this->hasMany(Booking::class, 'owner_id');
}



   

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
