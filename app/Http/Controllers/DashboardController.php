<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAlat = Alat::count();
        $totalKategori = Kategori::count();
        $totalPeminjaman = Peminjaman::count();
        $sedangDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $totalUser = User::count();
        $recentPeminjaman = Peminjaman::with(['user', 'detailPeminjaman'])->latest()->limit(5)->get();

        return view('dashboard', compact(
            'totalAlat',
            'totalKategori',
            'totalPeminjaman',
            'sedangDipinjam',
            'totalUser',
            'recentPeminjaman'
        ));
    }
}
