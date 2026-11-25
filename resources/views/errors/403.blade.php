@extends('layouts.app')

@section('title', 'Akses ditolak')

@section('content')
    <section class="plain-panel" aria-labelledby="heading">
        <h1 id="heading">Akses ditolak</h1>
        <p>Akun ini tidak punya izin untuk membuka halaman tersebut.</p>

        @auth
            <a class="button" href="{{ route('dashboard') }}">Kembali ke dashboard</a>
        @else
            <a class="button" href="{{ route('home') }}">Kembali ke beranda</a>
        @endauth
    </section>
@endsection
