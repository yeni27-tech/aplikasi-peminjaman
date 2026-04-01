@extends('layouts.app')
@section('title', 'Edit Alat')
@section('page-title', 'Edit Alat')

@section('content')
<div class="card" style="max-width: 550px">
    <div class="card-body">
        <form action="{{ route('alat.update', $data->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Alat</label>
                <input type="text" name="nama_alat" class="form-control @error('nama_alat') is-invalid @enderror" value="{{ old('nama_alat', $data->nama_alat) }}">
                @error('nama_alat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ old('id_kategori', $data->id_kategori) == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
                @error('id_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="2">{{ old('deskripsi', $data->deskripsi) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $data->jumlah) }}" min="1">
            </div>
            <div class="mb-3">
                <label class="form-label">Kondisi</label>
                <select name="kondisi" class="form-select">
                    <option value="baik" {{ old('kondisi', $data->kondisi) == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak" {{ old('kondisi', $data->kondisi) == 'rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="tersedia" {{ old('status', $data->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipinjam" {{ old('status', $data->status) == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Update</button>
            <a href="{{ route('alat.index') }}" class="btn btn-secondary btn-sm">Batal</a>
        </form>
    </div>
</div>
@endsection
