<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->get();
        $query = Menu::where('is_available', true)->with('category');

        if ($request->category) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $menus = $query->get();
        $cart = session('cart', []);

        return view('customer.menu', compact('menus', 'categories', 'cart'));
    }

    public function show($slug)
    {
        $menu = Menu::where('slug', $slug)
            ->with(['reviews' => function ($q) {
                $q->latest()->take(10);
            }])
            ->firstOrFail();

        return view('customer.menu-detail', compact('menu'));
    }
}