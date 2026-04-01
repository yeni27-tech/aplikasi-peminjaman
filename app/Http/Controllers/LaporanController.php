<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'detailPeminjaman.alat', 'pengembalian']);

        if ($request->dari) $query->whereDate('tanggal_pinjam', '>=', $request->dari);
        if ($request->sampai) $query->whereDate('tanggal_pinjam', '<=', $request->sampai);
        if ($request->status) $query->where('status', $request->status);

        $data = $query->latest()->get();
        return view('laporan.index', compact('data'));
    }

    public function cetak(Request $request)
    {
        $query = Peminjaman::with(['user', 'detailPeminjaman.alat', 'pengembalian']);

        if ($request->dari) $query->whereDate('tanggal_pinjam', '>=', $request->dari);
        if ($request->sampai) $query->whereDate('tanggal_pinjam', '<=', $request->sampai);
        if ($request->status) $query->where('status', $request->status);

        $data = $query->latest()->get();
        return view('laporan.cetak', compact('data'));
    }
}
