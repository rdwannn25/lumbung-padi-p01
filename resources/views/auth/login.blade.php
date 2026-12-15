<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Persediaan Beras Lumbung Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white text-center py-3">
                    <h5 class="mb-0 fw-bold">Sistem Persediaan Beras Lumbung Desa</h5>
                    <small>Kode Tema P01 - Ketahanan Pangan</small>
                </div>
                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email Pengguna</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kata Sandi</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Masuk ke Sistem</button>
                    </form>
                    <hr>
                    <small class="text-muted d-block">
                        <strong>Akun Simulasi:</strong><br>
                        Petugas: <code>petugas@lumbung.desa.id</code> / <code>password123</code><br>
                        Pimpinan: <code>pimpinan@lumbung.desa.id</code> / <code>password123</code>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
