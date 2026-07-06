<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'menu_id', 'reviewer_name', 'table_number',
        'rating', 'comment', 'is_approved'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}