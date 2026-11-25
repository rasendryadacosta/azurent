@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <section class="account-panel" aria-labelledby="heading">
        <h1 id="heading">Masuk</h1>

        <form method="POST" action="{{ route('login.store') }}" class="account-form">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" autocomplete="email"
                    value="{{ is_string(old('email')) ? old('email') : '' }}" required
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <span id="email-error" class="field-error" role="alert">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                @error('password')
                    <span id="password-error" class="field-error" role="alert">{{ $message }}</span>
                @enderror
            </div>

            <button class="button" type="submit">Masuk</button>
        </form>

        <p class="account-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai Penyewa</a></p>
    </section>
@endsection
