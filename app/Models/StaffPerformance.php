<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffPerformance extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'date',
        'orders_handled',
        'avg_response_time',
    ];

    protected $casts = [
        'date' => 'date',
        'orders_handled' => 'integer',
        'avg_response_time' => 'integer',
    ];

    /**
     * Relasi ke user (staff)
     */
    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
