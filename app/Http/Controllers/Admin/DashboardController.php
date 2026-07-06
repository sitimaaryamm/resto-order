<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Menu;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders'   => Order::count(),
            'pending_orders' => Order::where('order_status', 'confirmed')->count(),
            'today_revenue'  => Order::where('payment_status', 'paid')
                                    ->whereDate('created_at', today())
                                    ->sum('total'),
            'total_menus'    => Menu::count(),
        ];

        $recentOrders = Order::with('items')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}