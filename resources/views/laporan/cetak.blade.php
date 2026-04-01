<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-size: 13px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body class="p-3">
    <div class="text-center mb-3">
        <h5 class="mb-0">Laporan Peminjaman Alat</h5>
        <small class="text-muted">Dicetak: {{ now()->format('d/m/Y H:i') }}</small>
    </div>

    <table class="table table-sm table-bordered">
        <thead class="table-dark">
            <tr><th>No</th><th>Peminjam</th><th>Tgl Pinjam</th><th>Alat</th><th>Status</th><th>Tgl Kembali</th><th>Denda</th></tr>
        </thead>
        <tbody>
            @forelse($data as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->user->username ?? '-' }}</td>
                <td>{{ $p->tanggal_pinjam }}</td>
                <td>
                    @foreach($p->detailPeminjaman as $d)
                        {{ $d->alat->nama_alat ?? '-' }} ({{ $d->jumlah }})<br>
                    @endforeach
                </td>
                <td>{{ $p->status }}</td>
                <td>{{ $p->pengembalian->tanggal_kembali ?? '-' }}</td>
                <td>{{ $p->pengembalian && $p->pengembalian->denda > 0 ? 'Rp ' . number_format($p->pengembalian->denda, 0, ',', '.') : '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="no-print mt-2">
        <button onclick="window.print()" class="btn btn-primary btn-sm">Print</button>
        <button onclick="window.close()" class="btn btn-secondary btn-sm">Tutup</button>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>
