<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',        // 'percentage' or 'fixed'
        'value',
        'min_purchase',
        'expiry_date',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'value' => 'decimal:2',
        'min_purchase' => 'decimal:2',
    ];

    /**
     * Cek apakah promo masih aktif
     */
    public function isValid()
    {
        return $this->expiry_date->isFuture();
    }

    /**
     * Hitung diskon berdasarkan total belanja
     */
    public function calculateDiscount($subtotal)
    {
        if ($subtotal < $this->min_purchase) {
            return 0;
        }

        if ($this->type === 'percentage') {
            return $subtotal * ($this->value / 100);
        }

        // fixed amount
        return min($this->value, $subtotal);
    }
}
