<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Judul dan stylesheet dipakai bersama di setiap halaman. --}}
    <title>@yield('title', 'Beranda') | Azurent</title>
    <link rel="stylesheet" href="{{ asset('css/azurent.css') }}">
</head>
<body>
    <header class="site-header">
        <nav class="container nav" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="wordmark">Azur<span>ent</span></a>

            <div class="nav-actions">
                {{-- Isi menu disesuaikan dengan status login pengguna. --}}
                @auth
                    <a href="{{ route('dashboard') }}" class="button button-quiet">Dashboard</a>
                    {{-- Form keluar mengakhiri sesi lewat POST yang dilindungi CSRF. --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="button button-quiet" type="submit">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="button button-quiet">Masuk</a>
                    <a href="{{ route('register') }}" class="button">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>
    <main class="container main-content">
        {{-- Isi masing-masing halaman ditampilkan di sini. --}}
        @yield('content')
    </main>
</body>
</html>
