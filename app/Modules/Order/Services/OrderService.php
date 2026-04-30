<?php

namespace App\Modules\Order\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use App\Models\Table;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderService
{
    public function createOrder(array $data, ?User $customer = null)
    {
        DB::beginTransaction();
        try {
            $subtotal = 0;
            // Hitung subtotal dan cek stok
            foreach ($data['items'] as $item) {
                $menu = MenuItem::findOrFail($item['menu_item_id']);
                if ($menu->stock < $item['quantity']) {
                    throw new \Exception("Stok {$menu->name} tidak mencukupi (sisa: {$menu->stock})");
                }
                $subtotal += $menu->price * $item['quantity'];
            }

            // Generate order number
            $orderNumber = 'ORD' . date('YmdHis') . rand(100, 999);

            $order = Order::create([
                'order_number' => $orderNumber,
                'type' => $data['type'],
                'table_id' => $data['table_id'] ?? null,
                'customer_id' => $customer?->id,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'] ?? null,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount' => $data['discount'] ?? 0,
                'total' => $subtotal - ($data['discount'] ?? 0),
                'processed_by' => Auth::id(),
                'is_paid' => false,
            ]);

            // Simpan item dan kurangi stok
            foreach ($data['items'] as $item) {
                $menu = MenuItem::find($item['menu_item_id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $item['menu_item_id'],
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
                    'subtotal' => $menu->price * $item['quantity'],
                    'notes' => $item['notes'] ?? null,
                ]);
                // Kurangi stok
                $menu->decrement('stock', $item['quantity']);
            }

            // Update status meja jika dine-in
            if ($data['type'] === 'dine_in' && $data['table_id']) {
                Table::where('id', $data['table_id'])->update(['status' => 'occupied']);
            }

            DB::commit();
            return $order->load('items.menuItem');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateStatus(Order $order, string $newStatus)
    {
        $allowed = ['confirmed', 'cooking', 'ready', 'completed', 'cancelled'];
        if (!in_array($newStatus, $allowed)) {
            throw new \Exception('Status tidak valid');
        }

        // Validasi urutan status tidak bisa skip (opsional)
        $statusOrder = ['pending', 'confirmed', 'cooking', 'ready', 'completed'];
        $currentIndex = array_search($order->status, $statusOrder);
        $newIndex = array_search($newStatus, $statusOrder);
        if ($newStatus !== 'cancelled' && $newIndex < $currentIndex) {
            throw new \Exception('Tidak dapat mengubah status ke status sebelumnya');
        }

        DB::beginTransaction();
        try {
            $oldStatus = $order->status;
            $order->status = $newStatus;
            if ($newStatus === 'confirmed' && !$order->confirmed_at) {
                $order->confirmed_at = now();
            }
            if ($newStatus === 'completed' && !$order->completed_at) {
                $order->completed_at = now();
                // Kembalikan meja ke available jika dine-in
                if ($order->type === 'dine_in' && $order->table_id) {
                    Table::where('id', $order->table_id)->update(['status' => 'available']);
                }
                // Tambah poin member
                if ($order->customer_id) {
                    $pointsEarned = floor($order->total / 10000); // Rp10.000 = 1 poin
                    $order->customer->increment('points', $pointsEarned);
                }
            }
            if ($newStatus === 'cancelled' && $order->type === 'dine_in' && $order->table_id) {
                Table::where('id', $order->table_id)->update(['status' => 'available']);
                // Kembalikan stok?
                foreach ($order->items as $item) {
                    $item->menuItem->increment('stock', $item->quantity);
                }
            }
            $order->save();

            // Catat performa staff jika status berubah ke completed
            /** @var \App\Models\User|null $user */
            $user = Auth::user();
            if ($newStatus === 'completed' && $user && $user->hasRole('staff')) {
                \App\Models\StaffPerformance::updateOrCreate(
                    ['staff_id' => Auth::id(), 'date' => now()->toDateString()],
                    ['orders_handled' => DB::raw('orders_handled + 1')]
                );
            }

            DB::commit();
            return $order;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
