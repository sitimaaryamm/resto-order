@extends('layouts.admin')
@section('title', 'Kelola Meja')
@section('page-title', 'Kelola Meja')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h6 class="fw-bold mb-3">Tambah Meja Baru</h6>
        <form method="POST" action="{{ route('admin.mejas.store') }}" class="row g-2">
            @csrf
            <div class="col-md-4">
                <input type="text" name="nomor_meja" class="form-control" placeholder="Contoh: A1, VIP1" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-danger w-100">Tambah</button>
            </div>
        </form>
        @error('nomor_meja')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h6 class="fw-bold mb-3">Daftar Meja ({{ $mejas->count() }} meja)</h6>
        <table class="table">
            <thead>
                <tr>
                    <th>No. Meja</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mejas as $meja)
                <tr>
                    <td>{{ $meja->nomor_meja }}</td>
                    <td>
                        <span class="badge {{ $meja->status === 'kosong' ? 'bg-success' : 'bg-danger' }}">
                            {{ ucfirst($meja->status) }}
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.mejas.update-status', $meja->id) }}" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary btn-sm">
                                Set {{ $meja->status === 'kosong' ? 'Terisi' : 'Tersedia' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.mejas.destroy', $meja->id) }}" class="d-inline"
                              onsubmit="return confirm('Yakin hapus meja ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center text-muted">Belum ada meja.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection