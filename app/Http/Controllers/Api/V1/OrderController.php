<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\OrderRequest;
use App\Http\Requests\Api\UpdateStatusRequest;
use App\Modules\Order\Services\OrderService;
use App\Models\Order;
use App\Http\Resources\Api\V1\OrderResource;




class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Membuat order baru
     */
    public function store(OrderRequest $request)
    {
        try {
            $order = $this->orderService->createOrder(
                $request->validated(),
                $request->user()
            );
            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat',
                'data' => new OrderResource($order->load('items.menuItem'))
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Daftar order user (customer) atau antrian (staff/owner)
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Order::with('items.menuItem', 'customer', 'processor', 'table');

        if ($user->hasRole('customer')) {
            // Customer hanya melihat pesanannya sendiri
            $query->where('customer_id', $user->id);
        } elseif ($user->hasRole('staff')) {
            // Staff melihat semua pesanan yang pending/proses
            $query->whereIn('status', ['pending', 'confirmed', 'cooking', 'ready']);
        }
        // Owner bisa melihat semua

        // Filter status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate($request->get('per_page', 20));
        return OrderResource::collection($orders);
    }

    /**
     * Detail satu order
     */
    public function show($id)
    {
        $order = Order::with('items.menuItem', 'customer', 'processor', 'table')
            ->findOrFail($id);

        // Authorize: customer hanya bisa lihat pesanannya sendiri
        $user = request()->user();
        if ($user->hasRole('customer') && $order->customer_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        return new OrderResource($order);
    }

    /**
     * Update status order (untuk staff & owner)
     */
    public function updateStatus(UpdateStatusRequest $request, $id)
    {
        $order = Order::findOrFail($id);

        try {
            $updatedOrder = $this->orderService->updateStatus($order, $request->status);
            return response()->json([
                'success' => true,
                'message' => 'Status pesanan berhasil diperbarui',
                'data' => new OrderResource($updatedOrder->load('items.menuItem'))
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
