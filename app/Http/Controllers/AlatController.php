<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index()
    {
        $data = Alat::with('kategori')->get();
        return view('alat.index', compact('data'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('alat.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required',
            'id_kategori' => 'required',
            'deskripsi' => 'required',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required',
        ]);
        Alat::create(array_merge($request->all(), ['status' => 'tersedia']));
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => 'Tambah Alat', 'keterangan' => $request->nama_alat]);
        return redirect()->route('alat.index')->with('success', 'Alat berhasil ditambah');
    }

    public function edit($id)
    {
        $data = Alat::findOrFail($id);
        $kategoris = Kategori::all();
        return view('alat.edit', compact('data', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_alat' => 'required',
            'id_kategori' => 'required',
            'deskripsi' => 'required',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required',
            'status' => 'required',
        ]);
        $alat = Alat::findOrFail($id);
        $alat->update($request->all());
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => 'Edit Alat', 'keterangan' => $request->nama_alat]);
        return redirect()->route('alat.index')->with('success', 'Alat berhasil diupdate');
    }

    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => 'Hapus Alat', 'keterangan' => $alat->nama_alat]);
        $alat->delete();
        return redirect()->route('alat.index')->with('success', 'Alat berhasil dihapus');
    }
}
