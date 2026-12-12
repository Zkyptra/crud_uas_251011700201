<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | {{ config('libraryhub.nama') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <style>
        body { font-family: 'Poppins', system-ui, sans-serif; }
        .login-latar {
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.5rem;
            background:
                linear-gradient(135deg, rgba(62, 17, 32, .86), rgba(43, 35, 38, .78)),
                url('{{ asset('images/perpustakaan.jpg') }}') center / cover no-repeat;
        }
        .login-kartu { width: 410px; max-width: 100%; background: #fff; border-radius: 20px; padding: 2rem 1.8rem; box-shadow: 0 24px 60px rgba(0, 0, 0, .4); }
        .login-brand { font-family: 'Playfair Display', Georgia, serif; font-size: 1.9rem; color: #5B1A2B; font-weight: 700; }
        .login-brand span { color: #B98528; }
        .btn-login { background: #5B1A2B; border: 0; color: #fff; font-weight: 600; padding: .7rem; border-radius: 10px; }
        .btn-login:hover { background: #3E1120; color: #fff; }
        .form-control { padding: .65rem .9rem; border-radius: 10px; }
        .form-control:focus { border-color: #D9A441; box-shadow: 0 0 0 .2rem rgba(217, 164, 65, .25); }
    </style>
</head>

<body>
    <div class="login-latar">
        <div class="login-kartu">
            <div class="text-center mb-4">
                <div class="login-brand">Library<span>Hub</span></div>
                <p class="text-muted small mb-0">Login Administrator &middot; Rekayasa Web | SI UNPAM</p>
            </div>

            @if (session('error'))
                <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="alert alert-success py-2 small">{{ session('success') }}</div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label small fw-semibold">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username"
                        class="form-control @error('username') is-invalid @enderror" placeholder="Masukkan username" autofocus>
                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label small fw-semibold">Password</label>
                    <input type="password" id="password" name="password" autocomplete="current-password"
                        class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="ingat" id="ingat" value="1">
                    <label class="form-check-label small" for="ingat">Ingat saya di perangkat ini</label>
                </div>
                <button type="submit" class="btn btn-login w-100">Masuk ke dashboard &rarr;</button>
            </form>

            <div class="text-center mt-3 pt-3 border-top">
                <div class="small text-muted mb-2">Area khusus administrator</div>
                <a href="{{ route('beranda') }}" class="small text-decoration-none" style="color:#5B1A2B">&larr; Kembali ke katalog</a>
            </div>
        </div>
    </div>
</body>

</html>
