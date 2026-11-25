<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | Azurent</title>
    <link rel="stylesheet" href="{{ asset('css/azurent.css') }}">
</head>
<body>
    <header class="site-header">
        <nav class="container nav" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="wordmark">Azur<span>ent</span></a>

            <div class="nav-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="button button-quiet">Dashboard</a>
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
        @yield('content')
    </main>
</body>
</html>
