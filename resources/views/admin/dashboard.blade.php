@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stat Cards --}}
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card stat-card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3 me-3">
                        <i class="bi bi-receipt text-danger fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Total Pesanan</p>
                        <h3 class="fw-bold mb-0">{{ $stats['total_orders'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3 me-3">
                        <i class="bi bi-hourglass-split text-warning fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Perlu Diproses</p>
                        <h3 class="fw-bold mb-0">{{ $stats['pending_orders'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                        <i class="bi bi-cash-stack text-success fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Pendapatan Hari Ini</p>
                        <h3 class="fw-bold mb-0">
                            Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                        <i class="bi bi-journal-text text-primary fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Total Menu</p>
                        <h3 class="fw-bold mb-0">{{ $stats['total_menus'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Pesanan Terbaru --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Pesanan Masuk Terbaru</h6>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-danger">
            Lihat Semua
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Meja</th>
                        <th>Total</th>
                        <th>Status Bayar</th>
                        <th>Status Pesanan</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td><strong>{{ $order->order_code }}</strong></td>
                        <td>{{ $order->table_number }}</td>
                        <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td>
                            @if($order->payment_status === 'paid')
                                <span class="badge bg-success">Lunas</span>
                            @elseif($order->payment_status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @else
                                <span class="badge bg-danger">Gagal</span>
                            @endif
                        </td>
                        <td>
                            @php
                            $statusColor = match($order->order_status) {
                                'waiting_payment' => 'secondary',
                                'confirmed'       => 'info',
                                'preparing'       => 'warning',
                                'ready'           => 'primary',
                                'completed'       => 'success',
                                'cancelled'       => 'danger',
                                default           => 'secondary',
                            };
                            @endphp
                            <span class="badge bg-{{ $statusColor }}">{{ $order->status_label }}</span>
                        </td>
                        <td><small class="text-muted">{{ $order->created_at->diffForHumans() }}</small></td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada pesanan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection