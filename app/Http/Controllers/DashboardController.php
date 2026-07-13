<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\InventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $orderStatusCounts = Order::selectRaw("status, count(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        $overdueOrders = Order::overdue()
            ->with('customer')
            ->orderBy('estimasi_selesai')
            ->limit(10)
            ->get();

        $lowStockItems = InventoryItem::lowStock()
            ->orderBy('saldo_stok')
            ->limit(10)
            ->get();

        $revenueDaily = Order::selectRaw("DATE(created_at) as date, SUM(total) as total")
            ->where('created_at', '>=', now()->subDays(30))
            ->where('status', 'selesai')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $revenueMonthly = Order::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total) as total")
            ->where('created_at', '>=', now()->subMonths(12))
            ->where('status', 'selesai')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('dashboard', compact(
            'orderStatusCounts',
            'overdueOrders',
            'lowStockItems',
            'revenueDaily',
            'revenueMonthly'
        ));
    }
}
