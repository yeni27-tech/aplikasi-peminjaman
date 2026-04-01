@extends('layouts.app')
@section('title', 'Pengembalian')
@section('page-title', 'Data Pengembalian')

@section('content')
<div class="mb-3">
    <a href="{{ route('pengembalian.create') }}" class="btn btn-primary btn-sm">+ Tambah Pengembalian</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th><th>Peminjam</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Denda</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->peminjaman->user->username ?? '-' }}</td>
                    <td>{{ $p->peminjaman->tanggal_pinjam ?? '-' }}</td>
                    <td>{{ $p->tanggal_kembali }}</td>
                    <td><span class="badge bg-success">{{ $p->status }}</span></td>
                    <td>{{ $p->denda > 0 ? 'Rp ' . number_format($p->denda, 0, ',', '.') : '-' }}</td>
                    <td>
                        <a href="{{ route('pengembalian.show', $p->id) }}" class="btn btn-sm btn-info">Detail</a>
                        <a href="{{ route('pengembalian.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('pengembalian.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
