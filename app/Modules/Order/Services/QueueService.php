<?php

namespace App\Modules\Order\Services;

use App\Models\Order;

class QueueService
{
    /**
     * Generate nomor antrian berdasarkan format BR-02
     * Dine In: A01, A02, ...
     * Take Away: B01, B02, ...
     * Reset setiap hari
     */
    public function generateQueueNumber(Order $order)
    {
        $prefix = $order->type === 'dine_in' ? 'A' : 'B';

        // Hitung jumlah order dengan tipe sama dan dibuat hari ini
        $countToday = Order::where('type', $order->type)
            ->whereDate('created_at', today())
            ->count();

        $number = str_pad($countToday + 1, 2, '0', STR_PAD_LEFT);
        return $prefix . $number;
    }
}
