<?php

namespace App\Http\Controllers\Customer;

use App\Models\Meja;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);
        $mejaKosong = Meja::where('status', 'kosong')->get();
        return view('customer.cart', compact('cart', 'total', 'mejaKosong'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'qty'     => 'integer|min:1',
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $cart = session('cart', []);
        $id   = $menu->id;

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $request->qty ?? 1;
        } else {
            $cart[$id] = [
                'id'    => $menu->id,
                'name'  => $menu->name,
                'price' => $menu->price,
                'image' => $menu->image,
                'qty'   => $request->qty ?? 1,
                'notes' => $request->notes ?? '',
            ];
        }

        session(['cart' => $cart]);

        return response()->json([
            'success' => true,
            'message' => $menu->name . ' ditambahkan ke keranjang',
            'count'   => count($cart),
        ]);
    }

    public function update(Request $request, $menuId)
    {
        $cart = session('cart', []);

        if (isset($cart[$menuId])) {
            if ($request->qty <= 0) {
                unset($cart[$menuId]);
            } else {
                $cart[$menuId]['qty'] = $request->qty;
            }
            session(['cart' => $cart]);
        }

        return back();
    }

    public function remove($menuId)
    {
        $cart = session('cart', []);
        unset($cart[$menuId]);
        session(['cart' => $cart]);

        return back();
    }

    public function clear()
    {
        session()->forget('cart');
        return back();
    }
}