<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\DetailPeminjaman;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $data = Peminjaman::with(['user', 'detailPeminjaman.alat', 'pengembalian'])->latest()->get();
        return view('peminjaman.index', compact('data'));
    }

    public function create()
    {
        $alats = Alat::where('status', 'tersedia')->get();
        $users = User::all();
        return view('peminjaman.create', compact('alats', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required',
            'tanggal_pinjam' => 'required|date',
            'alat' => 'required|array|min:1',
        ]);

        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::create([
                'id_user' => $request->id_user,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'status' => 'dipinjam',
            ]);

            foreach ($request->alat as $item) {
                if (empty($item['id_alat'])) continue;

                $alat = Alat::findOrFail($item['id_alat']);

                if ($alat->jumlah < $item['jumlah']) {
                    throw new \Exception("Stok {$alat->nama_alat} tidak cukup. Stok: {$alat->jumlah}");
                }

                DetailPeminjaman::create([
                    'id_peminjaman' => $peminjaman->id,
                    'id_alat' => $alat->id,
                    'jumlah' => $item['jumlah'],
                ]);

                $alat->jumlah -= $item['jumlah'];
                if ($alat->jumlah == 0) $alat->status = 'dipinjam';
                $alat->save();
            }

            LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => 'Tambah Peminjaman', 'keterangan' => 'ID Peminjaman: ' . $peminjaman->id]);
            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambah');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $data = Peminjaman::with(['user', 'detailPeminjaman.alat', 'pengembalian'])->findOrFail($id);
        return view('peminjaman.show', compact('data'));
    }

    public function edit($id)
    {
        $data = Peminjaman::with('detailPeminjaman.alat')->findOrFail($id);
        $alats = Alat::all();
        $users = User::all();
        return view('peminjaman.edit', compact('data', 'alats', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_user' => 'required',
            'tanggal_pinjam' => 'required|date',
            'alat' => 'required|array|min:1',
        ]);

        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::with('detailPeminjaman.alat')->findOrFail($id);

            // kembalikan stok lama
            foreach ($peminjaman->detailPeminjaman as $detail) {
                $detail->alat->jumlah += $detail->jumlah;
                $detail->alat->status = 'tersedia';
                $detail->alat->save();
                $detail->delete();
            }

            $peminjaman->update([
                'id_user' => $request->id_user,
                'tanggal_pinjam' => $request->tanggal_pinjam,
            ]);

            foreach ($request->alat as $item) {
                if (empty($item['id_alat'])) continue;
                $alat = Alat::findOrFail($item['id_alat']);
                if ($alat->jumlah < $item['jumlah']) {
                    throw new \Exception("Stok {$alat->nama_alat} tidak cukup.");
                }
                DetailPeminjaman::create([
                    'id_peminjaman' => $peminjaman->id,
                    'id_alat' => $alat->id,
                    'jumlah' => $item['jumlah'],
                ]);
                $alat->jumlah -= $item['jumlah'];
                if ($alat->jumlah == 0) $alat->status = 'dipinjam';
                $alat->save();
            }

            LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => 'Edit Peminjaman', 'keterangan' => 'ID: ' . $peminjaman->id]);
            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::with('detailPeminjaman.alat')->findOrFail($id);
            foreach ($peminjaman->detailPeminjaman as $detail) {
                $detail->alat->jumlah += $detail->jumlah;
                $detail->alat->status = 'tersedia';
                $detail->alat->save();
                $detail->delete();
            }
            LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => 'Hapus Peminjaman', 'keterangan' => 'ID: ' . $peminjaman->id]);
            $peminjaman->delete();
            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
