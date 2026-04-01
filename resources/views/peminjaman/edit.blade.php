@extends('layouts.app')
@section('title', 'Edit Peminjaman')
@section('page-title', 'Edit Peminjaman')

@section('content')
<div class="card" style="max-width: 700px">
    <div class="card-body">
        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
        @endif

        <form action="{{ route('peminjaman.update', $data->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Peminjam</label>
                <select name="id_user" class="form-select" required>
                    @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ $data->id_user == $u->id ? 'selected' : '' }}>{{ $u->username }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" class="form-control" value="{{ $data->tanggal_pinjam }}" required>
            </div>

            <hr>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="fw-semibold">Detail Alat</label>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="tambahBaris()">+ Tambah Alat</button>
            </div>

            <table class="table table-sm table-bordered">
                <thead class="table-light">
                    <tr><th>Alat</th><th width="120">Jumlah</th><th width="60">Aksi</th></tr>
                </thead>
                <tbody id="barisAlat">
                    @foreach($data->detailPeminjaman as $i => $d)
                    <tr>
                        <td>
                            <select name="alat[{{ $i }}][id_alat]" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Alat --</option>
                                @foreach($alats as $a)
                                <option value="{{ $a->id }}" {{ $d->id_alat == $a->id ? 'selected' : '' }}>{{ $a->nama_alat }} (stok: {{ $a->jumlah }})</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="number" name="alat[{{ $i }}][jumlah]" class="form-control form-control-sm" value="{{ $d->jumlah }}" min="1" required></td>
                        <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusBaris(this)">-</button></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <button type="submit" class="btn btn-primary btn-sm">Update</button>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary btn-sm">Batal</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const alats = @json($alats);
    let counter = {{ $data->detailPeminjaman->count() }};

    function buatOption(selectedId = null) {
        let opts = '<option value="">-- Pilih Alat --</option>';
        alats.forEach(a => {
            opts += `<option value="${a.id}" ${selectedId == a.id ? 'selected' : ''}>${a.nama_alat} (stok: ${a.jumlah})</option>`;
        });
        return opts;
    }

    function tambahBaris() {
        const tbody = document.getElementById('barisAlat');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><select name="alat[${counter}][id_alat]" class="form-select form-select-sm" required>${buatOption()}</select></td>
            <td><input type="number" name="alat[${counter}][jumlah]" class="form-control form-control-sm" value="1" min="1" required></td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusBaris(this)">-</button></td>
        `;
        tbody.appendChild(tr);
        counter++;
    }

    function hapusBaris(btn) {
        const tbody = document.getElementById('barisAlat');
        if (tbody.rows.length <= 1) {
            alert('Minimal 1 alat harus dipilih');
            return;
        }
        btn.closest('tr').remove();
    }
</script>
@endpush
