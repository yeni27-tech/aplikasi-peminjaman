<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index()
    {
        $data = Pengembalian::with(['peminjaman.user', 'peminjaman.detailPeminjaman.alat'])->latest()->get();
        return view('pengembalian.index', compact('data'));
    }

    public function create()
    {
        // hanya peminjaman yang belum dikembalikan
        $peminjamans = Peminjaman::with('user')->where('status', 'dipinjam')->get();
        return view('pengembalian.create', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_peminjaman' => 'required|exists:peminjaman,id',
            'tanggal_kembali' => 'required|date',
        ]);

        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::with('detailPeminjaman.alat')->findOrFail($request->id_peminjaman);

            
            $tglPinjam = Carbon::parse($peminjaman->tanggal_pinjam);
            $tglKembali = Carbon::parse($request->tanggal_kembali);
            $selisih = $tglPinjam->diffInDays($tglKembali);
            $denda = $selisih > 7 ? ($selisih - 7) * 5000 : 0;

            Pengembalian::create([
                'id_peminjaman' => $peminjaman->id,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'dikembalikan',
                'denda' => $denda,
            ]);

            foreach ($peminjaman->detailPeminjaman as $detail) {
                $detail->alat->jumlah += $detail->jumlah;
                $detail->alat->status = 'tersedia';
                $detail->alat->save();
            }

            $peminjaman->status = 'dikembalikan';
            $peminjaman->save();

            LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => 'Pengembalian', 'keterangan' => 'ID Peminjaman: ' . $peminjaman->id . ', Denda: ' . $denda]);
            DB::commit();

            $msg = 'Pengembalian berhasil dicatat';
            if ($denda > 0) $msg .= '. Denda: Rp ' . number_format($denda, 0, ',', '.');
            return redirect()->route('pengembalian.index')->with('success', $msg);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $data = Pengembalian::with(['peminjaman.user', 'peminjaman.detailPeminjaman.alat'])->findOrFail($id);
        return view('pengembalian.show', compact('data'));
    }

    public function edit($id)
    {
        $data = Pengembalian::with('peminjaman.user')->findOrFail($id);
        return view('pengembalian.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_kembali' => 'required|date',
            'denda' => 'nullable|integer|min:0',
        ]);
        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->update($request->only('tanggal_kembali', 'denda'));
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => 'Edit Pengembalian', 'keterangan' => 'ID: ' . $pengembalian->id]);
        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil diupdate');
    }

    public function destroy($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => 'Hapus Pengembalian', 'keterangan' => 'ID: ' . $pengembalian->id]);
        $pengembalian->delete();
        return redirect()->route('pengembalian.index')->with('success', 'Data pengembalian dihapus');
    }
}
