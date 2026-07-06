<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code', 'table_number', 'customer_name',
        'subtotal', 'tax', 'total',
        'payment_status', 'order_status',
        'payment_proof', 'qr_code_path',
        'paid_at', 'confirmed_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateOrderCode()
    {
        $date = now()->format('Ymd');
        $last = static::whereDate('created_at', today())->count() + 1;
        return 'ORD-' . $date . '-' . str_pad($last, 3, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'waiting_payment' => 'Menunggu Pembayaran',
            'confirmed'       => 'Pesanan Dikonfirmasi',
            'preparing'       => 'Sedang Diproses',
            'ready'           => 'Siap Disajikan',
            'completed'       => 'Selesai',
            'cancelled'       => 'Dibatalkan',
        ];

        return $labels[$this->order_status] ?? $this->order_status;
    }
}