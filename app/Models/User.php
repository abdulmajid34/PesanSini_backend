<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasApiTokens, HasRoles, HasFactory; // pastikan HasRoles dan HasFactory sudah ada

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'points',
        'is_guest',
        'google_id'
    ];

    protected $hidden = ['password', 'remember_token'];

    /**
     * Relasi ke orders sebagai customer
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    /**
     * Relasi ke orders yang diproses oleh staff ini
     */
    public function processedOrders()
    {
        return $this->hasMany(Order::class, 'processed_by');
    }

    /**
     * Relasi ke staff performance
     */
    public function performances()
    {
        return $this->hasMany(StaffPerformance::class, 'staff_id');
    }

    /**
     * Relasi ke booking (jika member)
     */
    public function bookings()
    {
        return $this->hasMany(CustomerBooking::class);
    }
}
