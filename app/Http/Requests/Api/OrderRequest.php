<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'type' => 'required|in:dine_in,take_away',
            'table_id' => 'required_if:type,dine_in|nullable|exists:tables,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'discount' => 'nullable|numeric|min:0',
            'promo_code' => 'nullable|exists:promo_codes,code',
        ];
    }

    public function messages()
    {
        return [
            'type.required' => 'Tipe pesanan harus dipilih',
            'table_id.required_if' => 'Meja wajib dipilih untuk dine in',
            'customer_name.required' => 'Nama pelanggan wajib diisi',
            'items.required' => 'Minimal satu item pesanan',
            'items.*.menu_item_id.required' => 'Menu item tidak valid',
            'items.*.quantity.min' => 'Minimal quantity 1',
        ];
    }
}
