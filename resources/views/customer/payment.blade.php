@extends('layouts.app')
@section('title', 'Pembayaran')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow text-center">
                <div class="card-body p-5">
                    <div class="text-success mb-3">
                        <i class="bi bi-check-circle-fill fs-1"></i>
                    </div>
                    <h4 class="fw-bold">Pesanan Dibuat!</h4>
                    <p class="text-muted">Kode Pesanan: <strong class="text-danger">{{ $order->order_code }}</strong></p>
                    <p class="text-muted">Meja: <strong>{{ $order->table_number }}</strong></p>

                    <hr>
                    <h5 class="fw-bold mb-3">Scan QR untuk Membayar</h5>

                    @if($order->qr_code_path)
                    <div class="d-flex justify-content-center mb-3">
                        <img src="{{ asset('storage/' . $order->qr_code_path) }}"
                             alt="QR Code Pembayaran" style="width:220px; height:220px;">
                    </div>
                    @endif

                    <div class="bg-light rounded p-3 mb-4">
                        <p class="mb-1 text-muted small">Total yang harus dibayar</p>
                        <h3 class="fw-bold text-danger mb-0">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </h3>
                    </div>

                    {{-- Ringkasan Item --}}
                    <div class="text-start mb-4">
                        <h6 class="fw-bold">Rincian Pesanan:</h6>
                        @foreach($order->items as $item)
                        <div class="d-flex justify-content-between small">
                            <span>{{ $item->menu_name }} x{{ $item->quantity }}</span>
                            <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                        <hr class="my-2">
                        <div class="d-flex justify-content-between small">
                            <span>Pajak (10%)</span>
                            <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <p class="text-muted small mb-4">
                        Setelah melakukan pembayaran, klik tombol di bawah untuk konfirmasi.
                    </p>

                    <form action="{{ route('order.confirm-payment', $order->order_code) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold">
                            <i class="bi bi-check2-circle"></i> Saya Sudah Bayar
                        </button>
                    </form>

                    <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100 mt-2">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection