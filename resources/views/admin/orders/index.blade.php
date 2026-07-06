@extends('layouts.admin')
@section('title', 'Daftar Pesanan')
@section('page-title', 'Manajemen Pesanan')

@section('content')

{{-- Filter Status --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.orders.index') }}"
               class="btn btn-sm {{ !request('status') ? 'btn-danger' : 'btn-outline-secondary' }}">
                Semua
            </a>
            @foreach([
                'confirmed'  => 'Dikonfirmasi',
                'preparing'  => 'Diproses',
                'ready'      => 'Siap',
                'completed'  => 'Selesai',
                'cancelled'  => 'Dibatalkan',
            ] as $val => $label)
            <a href="{{ route('admin.orders.index', ['status' => $val]) }}"
               class="btn btn-sm {{ request('status') === $val ? 'btn-danger' : 'btn-outline-secondary' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>
    </div>
</div>

{{-- Tabel Pesanan --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Meja</th>
                        <th>Pelanggan</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td><strong class="text-danger">{{ $order->order_code }}</strong></td>
                        <td><span class="badge bg-dark">Meja {{ $order->table_number }}</span></td>
                        <td>{{ $order->customer_name ?? 'Anonim' }}</td>
                        <td><span class="badge bg-secondary">{{ $order->items->count() }} item</span></td>
                        <td class="fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td>
                            @if($order->payment_status === 'paid')
                                <span class="badge bg-success"><i class="bi bi-check"></i> Lunas</span>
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
                        <td><small class="text-muted">{{ $order->created_at->format('d/m H:i') }}</small></td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada pesanan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($orders->hasPages())
    <div class="card-footer bg-white">
        {{ $orders->links() }}
    </div>
    @endif
</div>

@endsection