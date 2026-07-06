@extends('layouts.admin')
@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan #' . $order->order_code)

@section('content')

<div class="row g-4">

    {{-- Info Pesanan --}}
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Rincian Item Pesanan</h6>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Menu</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->menu_name }}</strong>
                                @if($item->notes)
                                <br><small class="text-muted"><i class="bi bi-chat-left-text"></i> {{ $item->notes }}</small>
                                @endif
                            </td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">Rp {{ number_format($item->menu_price, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end">Subtotal</td>
                            <td class="text-end">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end">Pajak (10%)</td>
                            <td class="text-end">Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end fw-bold fs-5">Total</td>
                            <td class="text-end fw-bold fs-5 text-danger">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- Sidebar Info & Aksi --}}
    <div class="col-md-4">

        {{-- Info Pelanggan --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Informasi Pesanan</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr>
                        <td class="text-muted">Kode</td>
                        <td class="fw-bold text-danger">{{ $order->order_code }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Meja</td>
                        <td><strong>{{ $order->table_number }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Pelanggan</td>
                        <td>{{ $order->customer_name ?? 'Anonim' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Waktu</td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Bayar</td>
                        <td>
                            @if($order->payment_status === 'paid')
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td><span class="badge bg-danger">{{ $order->status_label }}</span></td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Aksi Admin --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Aksi</h6>
            </div>
            <div class="card-body d-grid gap-2">

                @if($order->order_status === 'confirmed')
                <form action="{{ route('admin.orders.approve', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-warning w-100">
                        <i class="bi bi-fire"></i> Mulai Proses Pesanan
                    </button>
                </form>
                @endif

                @if($order->order_status === 'preparing')
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="order_status" value="ready">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-bell"></i> Tandai Siap Disajikan
                    </button>
                </form>
                @endif

                @if($order->order_status === 'ready')
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="order_status" value="completed">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check2-all"></i> Selesaikan Pesanan
                    </button>
                </form>
                @endif

                @if(!in_array($order->order_status, ['completed', 'cancelled']))
                <form action="{{ route('admin.orders.cancel', $order) }}" method="POST"
                      onsubmit="return confirm('Yakin batalkan pesanan ini?')">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-x-circle"></i> Batalkan Pesanan
                    </button>
                </form>
                @endif

                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

    </div>
</div>

@endsection