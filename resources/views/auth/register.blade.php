@extends('layouts.auth')

@section('title', 'Register • SYAHDU')

@section('content')
    <div class="ramadan-auth-card">
        <h1 class="ramadan-auth-title">Buat akun SYAHDU</h1>
        <p class="ramadan-auth-subtitle">
            Simpan progres ibadah, jadwal shalat, dan catatan Ramadanmu dalam satu tempat.
        </p>

        @if ($errors->any())
            <ul class="ramadan-auth-errors" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('register') }}" class="ramadan-auth-form">
            @csrf

            <label class="ramadan-auth-field">
                <span>Nama</span>
                <input
                    type="text"
                    name="name"
                    class="ramadan-input"
                    autocomplete="name"
                    required
                    autofocus
                >
            </label>

            <label class="ramadan-auth-field">
                <span>Email</span>
                <input
                    type="email"
                    name="email"
                    class="ramadan-input"
                    autocomplete="email"
                    required
                >
            </label>

            <label class="ramadan-auth-field">
                <span>Password</span>
                <input
                    type="password"
                    name="password"
                    class="ramadan-input"
                    autocomplete="new-password"
                    required
                >
            </label>

            <label class="ramadan-auth-field">
                <span>Konfirmasi Password</span>
                <input
                    type="password"
                    name="password_confirmation"
                    class="ramadan-input"
                    autocomplete="new-password"
                    required
                >
            </label>

            <div class="ramadan-auth-actions">
                <button type="submit" class="ramadan-button ramadan-button-primary interactive-lift">
                    Daftar
                </button>
                <a href="{{ route('login') }}" class="ramadan-auth-link">
                    Sudah punya akun? Masuk
                </a>
            </div>
        </form>
    </div>
@endsection
