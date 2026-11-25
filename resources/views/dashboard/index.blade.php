@extends('layouts.app')

@section('title', $title)

@section('content')
    {{-- Dashboard menampilkan nama pengguna dan informasi sesuai role. --}}
    <section class="plain-panel" aria-labelledby="heading">
        <h1 id="heading">{{ $title }}</h1>
        <p>Kamu masuk sebagai <strong>{{ auth()->user()->name }}</strong>.</p>
        <p>{{ $description }}</p>
    </section>
@endsection
