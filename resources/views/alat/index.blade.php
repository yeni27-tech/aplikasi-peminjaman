@extends('layouts.app')
@section('title', 'Alat')
@section('page-title', 'Data Alat')

@section('content')
<div class="mb-3">
    <a href="{{ route('alat.create') }}" class="btn btn-primary btn-sm">+ Tambah Alat</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th><th>Nama Alat</th><th>Kategori</th><th>Jumlah</th><th>Kondisi</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $i => $a)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $a->nama_alat }}</td>
                    <td>{{ $a->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $a->jumlah }}</td>
                    <td>
                        <span class="badge bg-{{ $a->kondisi == 'baik' ? 'success' : 'danger' }}">{{ $a->kondisi }}</span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $a->status == 'tersedia' ? 'primary' : 'warning' }}">{{ $a->status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('alat.edit', $a->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('alat.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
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
