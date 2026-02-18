@extends('layouts.auth')

@section('title', 'Login • SYAHDU')

@section('content')
    <div class="ramadan-auth-card">
        <h1 class="ramadan-auth-title">Masuk ke SYAHDU</h1>
        <p class="ramadan-auth-subtitle">
            Selamat datang kembali. Lanjutkan perjalanan ibadah Ramadhanmu malam ini.
        </p>

        @if ($errors->any())
            <ul class="ramadan-auth-errors" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('login') }}" class="ramadan-auth-form">
            @csrf

            <label class="ramadan-auth-field">
                <span>Email</span>
                <input
                    type="email"
                    name="email"
                    class="ramadan-input"
                    autocomplete="email"
                    required
                    autofocus
                >
            </label>

            <label class="ramadan-auth-field">
                <span>Password</span>
                <input
                    type="password"
                    name="password"
                    class="ramadan-input"
                    autocomplete="current-password"
                    required
                >
            </label>

            <div class="ramadan-auth-actions">
                <button type="submit" class="ramadan-button ramadan-button-primary interactive-lift">
                    Masuk
                </button>
                <a href="{{ route('register') }}" class="ramadan-auth-link">
                    Belum punya akun? Daftar
                </a>
            </div>
        </form>
    </div>
@endsection
