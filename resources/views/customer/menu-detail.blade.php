@extends('layouts.app')

@section('title', $menu->name . ' - RestoOrder')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menu.index') }}">Menu</a></li>
            <li class="breadcrumb-item active">{{ $menu->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-md-5">
            @if($menu->image)
            <img src="{{ asset('storage/' . $menu->image) }}" class="img-fluid rounded shadow" alt="{{ $menu->name }}">
            @else
            <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                 style="height:300px; font-size:5rem;">🍽️</div>
            @endif
        </div>
        <div class="col-md-7">
            <span class="badge bg-danger mb-2">{{ $menu->category->name ?? '' }}</span>
            <h2 class="fw-bold">{{ $menu->name }}</h2>
            <p class="text-muted">{{ $menu->description }}</p>
            <h3 class="text-danger fw-bold mb-2">Rp {{ number_format($menu->price, 0, ',', '.') }}</h3>
            <span class="badge {{ $menu->is_available ? 'bg-success' : 'bg-secondary' }} mb-3">
                {{ $menu->is_available ? '✓ Tersedia' : 'Tidak Tersedia' }}
            </span>

            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="text-warning fs-5">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= round($menu->average_rating) ? '-fill' : '' }}"></i>
                    @endfor
                </span>
                <span class="text-muted small">{{ number_format($menu->average_rating, 1) }} dari 5.0</span>
                <span class="text-muted small">{{ $menu->reviews->count() }} ulasan</span>
            </div>

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="input-group" style="width:130px;">
                    <button class="btn btn-outline-secondary" onclick="changeQty(-1)">-</button>
                    <input type="number" id="qty" class="form-control text-center" value="1" min="1">
                    <button class="btn btn-outline-secondary" onclick="changeQty(1)">+</button>
                </div>
                <button class="btn btn-danger px-4 py-2 fw-bold" onclick="addToCart({{ $menu->id }}, '{{ $menu->name }}')">
                    <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                </button>
            </div>
        </div>
    </div>

    {{-- Tulis Ulasan --}}
    <div class="row mt-5">
        <div class="col-md-6">
            <h5 class="fw-bold mb-3">⭐ Tulis Ulasan</h5>
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('review.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Rating <span class="text-danger">*</span></label>
                            <div class="star-rating d-flex gap-2 fs-4">
                                @for($i = 1; $i <= 5; $i++)
                                <label>
                                    <input type="radio" name="rating" value="{{ $i }}" class="d-none">
                                    <i class="bi bi-star" style="cursor:pointer;" data-value="{{ $i }}"></i>
                                </label>
                                @endfor
                            </div>
                            <small id="rating-label" class="text-muted"></small>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label fw-bold">Nama</label>
                                <input type="text" name="reviewer_name" class="form-control" placeholder="Nama kamu">
                            </div>
                            <div class="col">
                                <label class="form-label fw-bold">Nomor Meja</label>
                                <select name="table_number" class="form-select">
                                    <option value="">-- Pilih Meja --</option>
                                    @foreach(\App\Models\Meja::all() as $meja)
                                        <option value="{{ $meja->nomor_meja }}">Meja {{ $meja->nomor_meja }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Komentar</label>
                            <textarea name="comment" class="form-control" rows="3" placeholder="Tulis ulasan kamu..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-send"></i> Kirim Ulasan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <h5 class="fw-bold mb-3">💬 Ulasan Pelanggan</h5>
            @forelse($menu->reviews as $review)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $review->reviewer_name ?? 'Anonim' }}</strong>
                        <span class="text-warning">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                            @endfor
                        </span>
                    </div>
                    <p class="text-muted small mb-0">{{ $review->comment }}</p>
                </div>
            </div>
            @empty
            <p class="text-muted">Belum ada ulasan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function changeQty(val) {
    const input = document.getElementById('qty');
    const newVal = parseInt(input.value) + val;
    if (newVal >= 1) input.value = newVal;
}

function addToCart(menuId, menuName) {
    const qty = document.getElementById('qty').value;
    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ menu_id: menuId, qty: parseInt(qty) })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            updateCartCount(data.count);
            alert(menuName + ' berhasil ditambahkan ke keranjang!');
        }
    });
}

const labels = ['', 'Buruk', 'Kurang', 'Cukup', 'Bagus', 'Sangat Bagus'];
document.querySelectorAll('.star-rating i').forEach((star, index) => {
    star.addEventListener('click', function() {
        const val = this.dataset.value;
        document.querySelector(`input[name="rating"][value="${val}"]`).checked = true;
        document.getElementById('rating-label').textContent = labels[val] + ' 😊';
        document.querySelectorAll('.star-rating i').forEach((s, i) => {
            s.className = i < val ? 'bi bi-star-fill text-warning' : 'bi bi-star text-warning';
        });
    });
});
</script>
@endpush