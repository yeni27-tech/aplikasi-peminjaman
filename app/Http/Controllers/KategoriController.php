<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index() {
        $data = Kategori::all();
        return view('kategori.index', compact('data'));
    }

    public function create() {
        return view('kategori.create');
    }

    public function store(Request $request) {
        $request->validate(['nama_kategori' => 'required']);
        Kategori::create($request->all());
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => 'Tambah Kategori', 'keterangan' => $request->nama_kategori]);
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambah');
    }

    public function edit($id) {
        $data = Kategori::findOrFail($id);
        return view('kategori.edit', compact('data'));
    }

    public function update(Request $request, $id) {
        $request->validate(['nama_kategori' => 'required']);
        $kategori = Kategori::findOrFail($id);
        $kategori->update($request->all());
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => 'Edit Kategori', 'keterangan' => $request->nama_kategori]);
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy($id) {
        $kategori = Kategori::findOrFail($id);
        LogAktivitas::create(['id_user' => auth()->id() ?? 1, 'aktivitas' => 'Hapus Kategori', 'keterangan' => $kategori->nama_kategori]);
        $kategori->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus');
    }
}
