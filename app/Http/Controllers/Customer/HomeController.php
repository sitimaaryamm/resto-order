<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->get();
        $featuredMenus = Menu::where('is_available', true)
            ->orderBy('average_rating', 'desc')
            ->take(6)
            ->get();

        return view('customer.home', compact('categories', 'featuredMenus'));
    }
}