@extends('layouts.app')
@section('title', 'Peminjaman')
@section('page-title', 'Data Peminjaman')

@section('content')
<div class="mb-3">
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">+ Tambah Peminjaman</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th><th>Peminjam</th><th>Tgl Pinjam</th><th>Jumlah Item</th><th>Status</th><th>Denda</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->user->username ?? '-' }}</td>
                    <td>{{ $p->tanggal_pinjam }}</td>
                    <td>{{ $p->detailPeminjaman->count() }} item</td>
                    <td>
                        <span class="badge bg-{{ $p->status == 'dipinjam' ? 'warning text-dark' : 'success' }}">{{ $p->status }}</span>
                    </td>
                    <td>
                        @if($p->pengembalian && $p->pengembalian->denda > 0)
                            Rp {{ number_format($p->pengembalian->denda, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('peminjaman.show', $p->id) }}" class="btn btn-sm btn-info">Detail</a>
                        @if($p->status == 'dipinjam')
                        <a href="{{ route('peminjaman.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('peminjaman.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                        @endif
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
