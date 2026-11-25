@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <section class="account-panel" aria-labelledby="heading">
        <h1 id="heading">Daftar</h1>
        <p>Buat akun Penyewa Azurent.</p>

        {{-- Form ini mengirim data pendaftaran akun Penyewa. --}}
        <form method="POST" action="{{ route('register.store') }}" class="account-form">
            @csrf

            {{-- Nama dan email tetap terisi kalau validasi gagal. --}}
            <div class="field">
                <label for="name">Nama lengkap</label>
                <input id="name" name="name" type="text" autocomplete="name"
                    value="{{ is_string(old('name')) ? old('name') : '' }}" required
                    @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name')
                    <span id="name-error" class="field-error" role="alert">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" autocomplete="email"
                    value="{{ is_string(old('email')) ? old('email') : '' }}" required
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <span id="email-error" class="field-error" role="alert">{{ $message }}</span>
                @enderror
            </div>

            {{-- Petunjuk dan kesalahan kata sandi ditampilkan di bawah kolom. --}}
            <div class="field">
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required
                    aria-describedby="password-note{{ $errors->has('password') ? ' password-error' : '' }}"
                    @error('password') aria-invalid="true" @enderror>
                <span id="password-note" class="field-note">Gunakan minimal 8 karakter.</span>
                @error('password')
                    <span id="password-error" class="field-error" role="alert">{{ $message }}</span>
                @enderror
            </div>

            {{-- Kolom ini dipakai untuk mengecek ulang kata sandi. --}}
            <div class="field">
                <label for="password_confirmation">Ulangi kata sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                    autocomplete="new-password" required
                    @error('password_confirmation') aria-invalid="true" aria-describedby="confirmation-error" @enderror>
                @error('password_confirmation')
                    <span id="confirmation-error" class="field-error" role="alert">{{ $message }}</span>
                @enderror
            </div>

            <button class="button" type="submit">Daftar</button>
        </form>

        <p class="account-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </section>
@endsection
