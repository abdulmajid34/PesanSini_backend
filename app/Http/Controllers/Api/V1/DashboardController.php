<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\MenuItem;
use App\Models\User;
use App\Models\StaffPerformance;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Statistik untuk owner
     */
    public function index()
    {
        // Total penjualan hari ini
        $todaySales = Order::whereDate('created_at', today())
            ->where('status', 'completed')
            ->sum('total');

        // Total order hari ini
        $todayOrders = Order::whereDate('created_at', today())->count();

        // Pending orders
        $pendingOrders = Order::where('status', 'pending')->count();

        // Rata-rata waktu penyelesaian (menit)
        $avgCompletion = Order::whereNotNull('completed_at')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(MINUTE, created_at, completed_at)) as avg_time'))
            ->value('avg_time') ?? 0;

        // Menu terlaris (top 5)
        $popularMenus = DB::table('order_items')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->select('menu_items.name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('menu_items.id', 'menu_items.name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        // Performa staff (orders handled hari ini)
        $staffPerformance = User::role('staff')
            ->leftJoin('staff_performances', 'users.id', '=', 'staff_performances.staff_id')
            ->whereDate('staff_performances.date', today())
            ->select('users.name', 'staff_performances.orders_handled')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'today_sales' => (float) $todaySales,
                'today_orders' => $todayOrders,
                'pending_orders' => $pendingOrders,
                'avg_completion_time' => round($avgCompletion),
                'popular_menus' => $popularMenus,
                'staff_performance' => $staffPerformance,
            ]
        ]);
    }
}
