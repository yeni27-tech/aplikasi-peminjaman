<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 mx-auto shadow" style="max-width:400px;">

        <h4 class="text-center mb-3">Register</h4>

        <!-- ALERT ERROR -->
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <input
                type="text"
                name="username"
                class="form-control mb-3"
                placeholder="username"
                required
            >

            <input
                type="email"
                name="email"
                class="form-control mb-3"
                placeholder="Email"
                required
            >

            <input
                type="password"
                name="password"
                class="form-control mb-3"
                placeholder="Password"
                required
            >

            <input
                type="password"
                name="password_confirmation"
                class="form-control mb-3"
                placeholder="Konfirmasi Password"
                required
            >

            <button class="btn btn-success w-100">Register</button>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}">Sudah punya akun?</a>
            </div>
        </form>

    </div>
</div>

</body>
</html>
