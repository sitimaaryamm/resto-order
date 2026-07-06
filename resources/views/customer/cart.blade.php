@extends('layouts.app')

@section('title', 'Keranjang Belanja - RestoOrder')

@section('content')
<div class="container py-4">
    <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
        <i class="bi bi-arrow-left"></i> Lanjut Belanja
    </a>
    <h4 class="fw-bold mb-4"><i class="bi bi-cart3"></i> Keranjang Belanja</h4>

    @if(empty(session('cart')))
    <div class="text-center py-5">
        <i class="bi bi-cart-x fs-1 text-muted"></i>
        <p class="text-muted mt-3">Keranjang kamu masih kosong!</p>
        <a href="{{ route('menu.index') }}" class="btn btn-danger">Pesan Sekarang</a>
    </div>
    @else
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Item Pesanan <span class="badge bg-danger">{{ count(session('cart')) }}</span></h6>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash"></i> Kosongkan
                            </button>
                        </form>
                    </div>

                    @php $subtotal = 0; @endphp
                    @foreach(session('cart') as $id => $item)
                    @php $subtotal += $item['price'] * $item['qty']; @endphp
                    <div class="d-flex align-items-center py-3 border-bottom">
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded me-3"
                             style="width:50px; height:50px; font-size:1.5rem;">
                            🍽️
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0">{{ $item['name'] }}</h6>
                            <small class="text-danger">Rp {{ number_format($item['price'], 0, ',', '.') }}</small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <form action="{{ route('cart.update', $id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="qty" value="{{ $item['qty'] - 1 }}">
                                <button class="btn btn-outline-secondary btn-sm">-</button>
                            </form>
                            <span class="fw-bold">{{ $item['qty'] }}</span>
                            <form action="{{ route('cart.update', $id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="qty" value="{{ $item['qty'] + 1 }}">
                                <button class="btn btn-outline-secondary btn-sm">+</button>
                            </form>
                            <span class="text-danger fw-bold ms-2">
                                Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                            </span>
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-link text-danger btn-sm">
                                    <i class="bi bi-trash"></i> hapus
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-receipt"></i> Ringkasan Pesanan</h6>
                    @php $tax = $subtotal * 0.1; $total = $subtotal + $tax; @endphp
                    <div class="d-flex justify-content-between text-muted small mb-2">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between text-muted small mb-3">
                        <span>Pajak (10%)</span>
                        <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold mb-4">
                        <span>Total</span>
                        <span class="text-danger">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <form action="{{ route('order.checkout') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-grid"></i> Pilih Meja <span class="text-danger">*</span>
                            </label>
                            <select name="meja_id" class="form-select" required>
                                <option value="">-- Pilih Meja --</option>
                                @forelse($mejaKosong as $meja)
                                    <option value="{{ $meja->id }}">Meja {{ $meja->nomor_meja }}</option>
                                @empty
                                    <option value="" disabled>Semua meja sedang penuh</option>
                                @endforelse
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-person"></i> Nama Pelanggan (opsional)
                            </label>
                            <input type="text" name="customer_name" class="form-control"
                                   placeholder="Nama kamu">
                        </div>
                        <button type="submit" class="btn btn-danger w-100 py-2 fw-bold">
                            <i class="bi bi-credit-card"></i> Checkout & Bayar
                        </button>
                        <p class="text-center text-muted small mt-2">
                            <i class="bi bi-shield-check"></i> Transaksi aman & terpercaya
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection