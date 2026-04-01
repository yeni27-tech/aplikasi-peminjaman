<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
@php
    $alat = \App\Models\Alat::count();
    $peminjaman = \App\Models\Peminjaman::count();
    $user = \App\Models\User::count();
    $kategori = \App\Models\Kategori::count();
@endphp

<body>
    <h1 class="text-center mt-4 text-primary">Dashboard</h1>
    <div class="card">
    <div class="card-body">
    <h5 class="card-title">Dashboard</h5>
    <div class="row">
        <div class="col-md-6">
        <div class="card">
            <div class="card-body">
            <h5 class="card-title">Total Alat</h5>
            <p class="card-text">{{$alat}}</p>
            </div>
        </div>
        </div>

        <div class="col-md-6">
        <div class="card">
            <div class="card-body">
            <h5 class="card-title">Total Peminjaman</h5>
            <p class="card-text">{{$peminjaman}}</p>
            </div>
        </div>
        </div>

        <div class="col-md-6">
        <div class="card">
            <div class="card-body">
            <h5 class="card-title">Total User</h5>
            <p class="card-text">{{$user}}</p>
            </div>
        </div>
        </div>

        <div class="col-md-6">
        <div class="card">
            <div class="card-body">
            <h5 class="card-title">Total Kategori</h5>
            <p class="card-text">{{$kategori}}</p>
            </div>
        </div>
        </div>

    </div>
    </div>
</div>
</body>
</html>
