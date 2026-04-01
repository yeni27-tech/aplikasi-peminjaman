@extends('layouts.app')
@section('title', 'Tambah Pengembalian')
@section('page-title', 'Tambah Pengembalian')

@section('content')
<div class="card" style="max-width: 550px">
    <div class="card-body">
        <form action="{{ route('pengembalian.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pilih Peminjaman</label>
                <select name="id_peminjaman" class="form-select" required id="selPeminjaman" onchange="updateInfo(this)">
                    <option value="">-- Pilih --</option>
                    @foreach($peminjamans as $p)
                    <option value="{{ $p->id }}" data-tgl="{{ $p->tanggal_pinjam }}" {{ request('id_peminjaman') == $p->id ? 'selected' : '' }}>
                        #{{ $p->id }} - {{ $p->user->username ?? '-' }} ({{ $p->tanggal_pinjam }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div id="infoTgl" class="alert alert-info d-none p-2 small"></div>

            <div class="mb-3">
                <label class="form-label">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" id="tglKembali" class="form-control" value="{{ date('Y-m-d') }}" required onchange="hitungDenda()">
            </div>

            <div class="mb-3">
                <label class="form-label">Estimasi Denda</label>
                <input type="text" id="estimasiDenda" class="form-control" readonly value="Rp 0">
                <small class="text-muted">Denda Rp 5.000/hari jika lebih dari 7 hari</small>
            </div>

            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary btn-sm">Batal</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateInfo(sel) {
        const opt = sel.options[sel.selectedIndex];
        const tgl = opt.dataset.tgl;
        const info = document.getElementById('infoTgl');
        if (tgl) {
            info.classList.remove('d-none');
            info.textContent = 'Tanggal pinjam: ' + tgl;
            hitungDenda();
        } else {
            info.classList.add('d-none');
        }
    }

    function hitungDenda() {
        const sel = document.getElementById('selPeminjaman');
        const opt = sel.options[sel.selectedIndex];
        const tglPinjam = opt.dataset.tgl;
        const tglKembali = document.getElementById('tglKembali').value;

        if (!tglPinjam || !tglKembali) return;

        const d1 = new Date(tglPinjam);
        const d2 = new Date(tglKembali);
        const selisih = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
        const terlambat = selisih > 7 ? selisih - 7 : 0;
        const denda = terlambat * 5000;

        document.getElementById('estimasiDenda').value = 'Rp ' + denda.toLocaleString('id-ID');
    }

    window.onload = function() {
        const sel = document.getElementById('selPeminjaman');
        if (sel.value) updateInfo(sel);
    }
</script>
@endpush
