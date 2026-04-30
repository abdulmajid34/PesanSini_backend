<?php

namespace App\Modules\Payment;

use App\Models\Order;

class PaymentService
{
    /**
     * Simulasi pembayaran (cash, debit, QRIS, transfer)
     * Untuk sekarang hanya ubah status is_paid menjadi true
     */
    public function processPayment(Order $order, string $method, float $amountPaid = null)
    {
        if ($order->is_paid) {
            throw new \Exception('Pesanan sudah dibayar');
        }
        if ($amountPaid && $amountPaid < $order->total) {
            throw new \Exception('Jumlah pembayaran kurang');
        }

        $order->payment_method = $method;
        $order->is_paid = true;
        $order->save();

        return $order;
    }
}
