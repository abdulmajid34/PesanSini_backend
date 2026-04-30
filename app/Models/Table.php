<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Order;
use App\Models\CustomerBooking;

class Table extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_code',
        'table_name',
        'capacity',
        'status',
        'booked_until'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function bookings()
    {
        return $this->hasMany(CustomerBooking::class);
    }
}
