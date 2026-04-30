<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class MenuItemResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => (float) $this->price,
            'stock' => $this->stock,
            'preparation_time' => $this->preparation_time,
            'category' => $this->category ? $this->category->name : null,
            'category_icon' => $this->category ? $this->category->icon : null,
            'image_url' => $this->image_url ? asset('storage/' . $this->image_url) : null,
            'is_available' => (bool) $this->is_available,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
