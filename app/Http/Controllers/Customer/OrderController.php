<?php

namespace App\Http\Controllers\Customer;

use App\Models\Meja;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class OrderController extends Controller
{
    public function checkoutForm()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        $mejaKosong = Meja::where('status', 'kosong')->get();

        return view('customer.checkout', compact('cart', 'mejaKosong'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'meja_id'       => 'required|exists:mejas,id',
            'customer_name' => 'nullable|string|max:100',
        ]);

        $meja = Meja::findOrFail($request->meja_id);
        if ($meja->status === 'terisi') {
            return back()->with('error', 'Meja sudah terisi, silakan pilih meja lain.');
        }

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);
        $tax      = $subtotal * 0.10;
        $total    = $subtotal + $tax;

        $order = Order::create([
            'order_code'    => Order::generateOrderCode(),
            'table_number'  => $meja->nomor_meja,
            'customer_name' => $request->customer_name,
            'subtotal'      => $subtotal,
            'tax'           => $tax,
            'total'         => $total,
            'payment_status'=> 'pending',
            'order_status'  => 'waiting_payment',
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'menu_id'    => $item['id'],
                'menu_name'  => $item['name'],
                'menu_price' => $item['price'],
                'quantity'   => $item['qty'],
                'subtotal'   => $item['price'] * $item['qty'],
                'notes'      => $item['notes'] ?? '',
            ]);
        }

        $meja->update(['status' => 'terisi']);

        // Generate QR Code
        $qrContent = json_encode([
            'order_code'   => $order->order_code,
            'total'        => $total,
            'table_number' => $order->table_number,
        ]);

        $qrPath = 'qrcodes/' . $order->order_code . '.svg';
        if (!file_exists(storage_path('app/public/qrcodes'))) {
            mkdir(storage_path('app/public/qrcodes'), 0755, true);
        }

        QrCode::format('svg')
            ->size(300)
            ->generate($qrContent, storage_path('app/public/' . $qrPath));

        $order->update(['qr_code_path' => $qrPath]);

        session()->forget('cart');

        // Simpan order_code ke session, biar nanti bisa dicek buat syarat review
        $orderedCodes = session('ordered_codes', []);
        $orderedCodes[] = $order->order_code;
        session(['ordered_codes' => $orderedCodes]);

        return redirect()->route('order.payment', $order->order_code);
    }

    public function payment($orderCode)
    {
        $order = Order::where('order_code', $orderCode)
            ->with('items')
            ->firstOrFail();

        return view('customer.payment', compact('order'));
    }

    public function confirmPayment(Request $request, $orderCode)
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();

        $order->update([
            'payment_status' => 'paid',
            'order_status'   => 'confirmed',
            'paid_at'        => now(),
        ]);

        return redirect()->route('order.status', $orderCode)
            ->with('success', 'Pembayaran dikonfirmasi! Pesanan sedang diproses.');
    }

    public function status($orderCode)
    {
        $order = Order::where('order_code', $orderCode)
            ->with('items')
            ->firstOrFail();

        return view('customer.status', compact('order'));
    }
}