<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') | {{ config('libraryhub.nama') }}</title>
    <meta name="description" content="@yield('deskripsi', config('libraryhub.singkat'))">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    {{-- Font (butuh internet; jika offline otomatis memakai font cadangan) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/libraryhub.css') }}">
</head>

<body @yield('body-atribut')>
    @include('partials.navbar')

    @if (session('success'))
        <div class="lh-toast alert alert-success shadow" role="alert" id="toastLH">
            {{ session('success') }}
            <button type="button" class="btn-close" aria-label="Tutup" onclick="this.parentNode.remove()"></button>
        </div>
    @endif

    @yield('content')

    @include('partials.footer')

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/beranda.js') }}"></script>
    <script>setTimeout(function () { var t = document.getElementById('toastLH'); if (t) t.remove(); }, 5000);</script>
    @stack('skrip')
</body>

</html>
