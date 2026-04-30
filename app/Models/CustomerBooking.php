<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'user_id',
        'table_id',
        'booked_at',
        'expires_at',
        'booking_code',
        'status',       // active, used, expired
    ];

    protected $casts = [
        'booked_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Relasi ke meja
     */
    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    /**
     * Relasi ke user (jika member yang booking)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope untuk booking yang masih aktif
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where('expires_at', '>', now());
    }
}
