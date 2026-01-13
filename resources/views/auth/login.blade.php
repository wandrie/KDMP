<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="{{ asset('img/kdmp.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="login-page">
    <div class="card login-card">
        <div class="card-header">
            <img src="{{ asset('img/kdmp.png') }}" class="logo-img" alt="Logo">
            <h3>Login</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Username atau Email</label>
                    <input type="text" name="login" class="form-control @error('login') is-invalid @enderror"
                        value="{{ old('login') }}" placeholder="Masukkan Username atau Email" required autofocus>
                    @error('login')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4 text-start">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" required
                            placeholder="Masukkan password">
                    </div>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    Masuk ke Sistem
                </button>
            </form>
        </div>
        `<div class="card-footer text-center">
            <p>&copy; 2025 Koperasi Desa Merah Putih</p>
            <p>Kecamatan Masbagik</p>
        </div>
</body>

</html>
