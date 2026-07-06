<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items')->latest();

        if ($request->status) {
            $query->where('order_status', $request->status);
        }

        $orders = $query->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.menu');
        return view('admin.orders.show', compact('order'));
    }

    public function approve(Order $order)
    {
        $order->update([
            'order_status'  => 'preparing',
            'confirmed_at'  => now(),
        ]);

        return back()->with('success', 'Pesanan #' . $order->order_code . ' disetujui!');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => 'required|in:preparing,ready,completed',
        ]);

        $order->update(['order_status' => $request->order_status]);

        return back()->with('success', 'Status pesanan diperbarui!');
    }

    public function cancel(Order $order)
    {
        $order->update([
            'order_status'   => 'cancelled',
            'payment_status' => 'failed',
        ]);

        return back()->with('success', 'Pesanan dibatalkan.');
    }
}