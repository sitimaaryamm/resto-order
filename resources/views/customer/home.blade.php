@extends('layouts.app')

@section('title', 'Selamat Datang - RestoOrder')

@section('content')

{{-- Hero Section --}}
<section class="bg-danger text-white py-5">
    <div class="container text-center py-4">
        <h1 class="display-4 fw-bold mb-3">🍽️ Pesan Makanan Favoritmu</h1>
        <p class="lead mb-4">Nikmati kemudahan pesan dari meja tanpa antri. Cepat, mudah, dan lezat!</p>
        <a href="{{ route('menu.index') }}" class="btn btn-warning btn-lg px-5 py-3 fw-bold">
            <i class="bi bi-bag-plus"></i> Pesan Sekarang
        </a>
    </div>
</section>

{{-- Kategori --}}
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-4">Kategori Menu</h2>
        <div class="row justify-content-center g-3">
            @foreach($categories as $cat)
            <div class="col-6 col-md-3">
                <a href="{{ route('menu.index', ['category' => $cat->slug]) }}"
                   class="card text-center text-decoration-none border-0 shadow-sm h-100 menu-card">
                    <div class="card-body py-4">
                        <div class="fs-1 mb-2">{{ $cat->icon }}</div>
                        <h6 class="fw-bold text-dark">{{ $cat->name }}</h6>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Menu Unggulan --}}
<section class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-4">⭐ Menu Terpopuler</h2>
        <div class="row g-4">
            @foreach($featuredMenus as $menu)
            <div class="col-6 col-md-4">
                <div class="card border-0 shadow-sm menu-card h-100">
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                         style="height:160px; font-size:3rem;">
                        🍽️
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $menu->name }}</h6>
                        <p class="text-muted small mb-2">{{ Str::limit($menu->description, 60) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-danger">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                            <small class="text-warning">
                                <i class="bi bi-star-fill"></i> {{ number_format($menu->average_rating, 1) }}
                            </small>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <button class="btn btn-danger w-100 btn-sm add-to-cart"
                                data-id="{{ $menu->id }}" data-name="{{ $menu->name }}">
                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('menu.index') }}" class="btn btn-outline-danger">Lihat Semua Menu</a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.querySelectorAll('.add-to-cart').forEach(btn => {
    btn.addEventListener('click', function () {
        const menuId = this.dataset.id;
        const menuName = this.dataset.name;

        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ menu_id: menuId, qty: 1 })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                updateCartCount(data.count);
                alert(data.message);
            }
        });
    });
});
</script>
@endpush