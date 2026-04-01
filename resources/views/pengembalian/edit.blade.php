@extends('layouts.app')
@section('title', 'Edit Pengembalian')
@section('page-title', 'Edit Pengembalian')

@section('content')
<div class="card" style="max-width: 500px">
    <div class="card-body">
        <p class="text-muted small">Peminjaman #{{ $data->id_peminjaman }} - {{ $data->peminjaman->user->username ?? '-' }}</p>
        <form action="{{ route('pengembalian.update', $data->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" class="form-control" value="{{ $data->tanggal_kembali }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Denda (Rp)</label>
                <input type="number" name="denda" class="form-control" value="{{ $data->denda ?? 0 }}" min="0">
                <small class="text-muted">Edit manual jika diperlukan</small>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Update</button>
            <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary btn-sm">Batal</a>
        </form>
    </div>
</div>
@endsection
