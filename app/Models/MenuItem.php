<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\OrderItem;

class MenuItem extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'preparation_time',
        'stock',
        'category_id',
        'image_url',
        'is_available'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
