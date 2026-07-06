@extends('layouts.app')
@section('title', 'Menu')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Menu Kami</h2>

    {{-- Filter & Search --}}
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari menu..." value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                    {{ $cat->icon }} {{ $cat->name }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-danger w-100">
                <i class="bi bi-search"></i> Cari
            </button>
        </div>
    </form>

    {{-- Grid Menu --}}
    <div class="row g-4">
        @forelse($menus as $menu)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm menu-card h-100">
                <a href="{{ route('menu.show', $menu->slug) }}">
                    <div class="bg-light d-flex align-items-center justify-content-center"
                         style="height:140px; font-size:2.5rem;">
                        🍽️
                    </div>
                </a>
                <div class="card-body p-3">
                    <a href="{{ route('menu.show', $menu->slug) }}" class="text-decoration-none text-dark">
                        <h6 class="fw-bold mb-1">{{ $menu->name }}</h6>
                    </a>
                    <small class="text-muted d-block mb-2">{{ $menu->category->name }}</small>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-danger">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                        <small class="text-warning">
                            <i class="bi bi-star-fill"></i>
                            {{ number_format($menu->average_rating, 1) }}
                            <span class="text-muted">({{ $menu->total_reviews }})</span>
                        </small>
                    </div>
                    <button class="btn btn-danger btn-sm w-100 add-to-cart"
                            data-id="{{ $menu->id }}" data-name="{{ $menu->name }}">
                        <i class="bi bi-cart-plus"></i> Tambah
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-search fs-1 text-muted"></i>
            <p class="text-muted mt-2">Menu tidak ditemukan</p>
        </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.add-to-cart').forEach(btn => {
    btn.addEventListener('click', function () {
        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ menu_id: this.dataset.id, qty: 1 })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                updateCartCount(data.count);
                this.innerHTML = '<i class="bi bi-check"></i> Ditambahkan!';
                setTimeout(() => this.innerHTML = '<i class="bi bi-cart-plus"></i> Tambah', 1500);
            }
        });
    });
});
</script>
@endpush