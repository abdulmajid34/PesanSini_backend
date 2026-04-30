<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;
use App\Models\Table;
use App\Models\User;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'type',
        'table_id',
        'customer_id',
        'customer_name',
        'customer_phone',
        'status',
        'subtotal',
        'discount',
        'total',
        'payment_method',
        'is_paid',
        'processed_by',
        'confirmed_at',
        'completed_at'
    ];

    protected $casts = [
        'confirmed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
