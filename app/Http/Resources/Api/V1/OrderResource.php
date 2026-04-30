<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'type' => $this->type,
            'status' => $this->status,
            'status_label' => $this->getStatusLabel(),
            'customer_name' => $this->customer_name,
            'customer_phone' => $this->customer_phone,
            'table_id' => $this->table_id,
            'table_name' => $this->table ? $this->table->table_name : null,
            'subtotal' => (float) $this->subtotal,
            'discount' => (float) $this->discount,
            'total' => (float) $this->total,
            'payment_method' => $this->payment_method,
            'is_paid' => (bool) $this->is_paid,
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'processed_by' => $this->processor ? $this->processor->name : null,
            'created_at' => $this->created_at->toDateTimeString(),
            'confirmed_at' => $this->confirmed_at?->toDateTimeString(),
            'completed_at' => $this->completed_at?->toDateTimeString(),
        ];
    }

    private function getStatusLabel()
    {
        $labels = [
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'cooking' => 'Dimasak',
            'ready' => 'Siap Diambil',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
        return $labels[$this->status] ?? $this->status;
    }
}
