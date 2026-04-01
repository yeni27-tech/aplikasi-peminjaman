@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')

@section('content')
<div class="card" style="max-width: 600px">
    <div class="card-body">
        <table class="table table-sm table-borderless">
            <tr><th width="140">ID Peminjaman</th><td>: {{ $data->id }}</td></tr>
            <tr><th>Peminjam</th><td>: {{ $data->user->username ?? '-' }}</td></tr>
            <tr><th>Tanggal Pinjam</th><td>: {{ $data->tanggal_pinjam }}</td></tr>
            <tr><th>Status</th><td>: <span class="badge bg-{{ $data->status == 'dipinjam' ? 'warning text-dark' : 'success' }}">{{ $data->status }}</span></td></tr>
            @if($data->pengembalian)
            <tr><th>Tgl Kembali</th><td>: {{ $data->pengembalian->tanggal_kembali }}</td></tr>
            <tr><th>Denda</th><td>: Rp {{ number_format($data->pengembalian->denda ?? 0, 0, ',', '.') }}</td></tr>
            @endif
        </table>

        <hr>
        <strong>Detail Alat:</strong>
        <table class="table table-sm table-bordered mt-2">
            <thead class="table-light">
                <tr><th>No</th><th>Nama Alat</th><th>Jumlah</th></tr>
            </thead>
            <tbody>
                @foreach($data->detailPeminjaman as $i => $d)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $d->alat->nama_alat ?? '-' }}</td>
                    <td>{{ $d->jumlah }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        @if($data->status == 'dipinjam')
        <a href="{{ route('pengembalian.create', ['id_peminjaman' => $data->id]) }}" class="btn btn-success btn-sm">Proses Pengembalian</a>
        @endif
    </div>
</div>
@endsection
