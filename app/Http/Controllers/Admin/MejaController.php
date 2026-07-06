<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meja;
use Illuminate\Http\Request;

class MejaController extends Controller
{
    public function index()
    {
        $mejas = Meja::orderBy('nomor_meja')->get();
        return view('admin.mejas.index', compact('mejas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_meja' => 'required|string|max:10|unique:mejas,nomor_meja',
        ]);

        Meja::create([
            'nomor_meja' => $request->nomor_meja,
            'status'     => 'kosong',
        ]);

        return back()->with('success', 'Meja berhasil ditambahkan.');
    }

    public function updateStatus(Meja $meja)
    {
        $meja->update([
            'status' => $meja->status === 'kosong' ? 'terisi' : 'kosong',
        ]);

        return back()->with('success', 'Status meja berhasil diubah.');
    }

    public function destroy(Meja $meja)
    {
        $meja->delete();
        return back()->with('success', 'Meja berhasil dihapus.');
    }
}