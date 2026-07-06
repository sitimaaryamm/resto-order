<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'menu_id'       => 'required|exists:menus,id',
            'rating'        => 'required|integer|min:1|max:5',
            'comment'       => 'nullable|string|max:500',
            'reviewer_name' => 'nullable|string|max:100',
            'table_number'  => 'nullable|string|max:10',
        ]);

        Review::create([
            'menu_id'       => $request->menu_id,
            'reviewer_name' => $request->reviewer_name ?? 'Anonim',
            'table_number'  => $request->table_number,
            'rating'        => $request->rating,
            'comment'       => $request->comment,
            'is_approved'   => true,
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $menu->updateRating();

        return back()->with('success', 'Ulasan berhasil dikirim!');
    }
}