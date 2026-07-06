@extends('layouts.admin')
@section('title', 'Manajemen Menu')
@section('page-title', 'Manajemen Menu')

@section('content')

<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('admin.menus.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-lg"></i> Tambah Menu
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $menu)
                <tr>
                    <td>
                        <strong>{{ $menu->name }}</strong>
                        <br><small class="text-muted">{{ Str::limit($menu->description, 50) }}</small>
                    </td>
                    <td><span class="badge bg-secondary">{{ $menu->category->name }}</span></td>
                    <td class="fw-bold text-danger">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                    <td>
                        <i class="bi bi-star-fill text-warning"></i>
                        {{ number_format($menu->average_rating, 1) }}
                        <small class="text-muted">({{ $menu->total_reviews }})</small>
                    </td>
                    <td>
                        @if($menu->is_available)
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-danger">Tidak Tersedia</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.menus.edit', $menu) }}"
                           class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Hapus menu ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                        Belum ada menu
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($menus->hasPages())
    <div class="card-footer bg-white">{{ $menus->links() }}</div>
    @endif
</div>

@endsection