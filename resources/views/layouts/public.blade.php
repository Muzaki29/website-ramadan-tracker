<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'SYAHDU • Ramadan Habit SaaS')</title>

        <link rel="icon" type="image/png" href="{{ asset('assets/brand/syahdu-logo.png') }}">
        <meta property="og:title" content="Syahdu">
        <meta property="og:description" content="Ramadan tracker modern">
        <meta property="og:image" content="{{ asset('assets/brand/syahdu-logo.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /*! tailwindcss v4 placeholder for local dev without build */
            </style>
        @endif
    </head>
    <body class="ramadan-body ramadan-landing-body">
        <div class="ramadan-shell ramadan-landing-shell">
            <header class="landing-header">
                <nav class="landing-nav">
                    <a href="{{ route('landing') }}" class="landing-brand">
                        <div class="landing-logo">
                            <img src="{{ asset('assets/brand/syahdu-logo.png') }}" alt="SYAHDU" class="landing-logo-image">
                        </div>
                        <div class="landing-brand-text">
                            <span class="landing-brand-kicker">Sistem Yakin Amal Harian Dalam Ukhuwah</span>
                            <span class="landing-brand-title">SYAHDU</span>
                        </div>
                    </a>

                    <div class="landing-nav-links">
                        <a href="#fitur" class="landing-nav-link">Fitur</a>
                        <a href="#preview" class="landing-nav-link">Preview</a>
                        <a href="#tentang" class="landing-nav-link">Tentang</a>
                    </div>

                    <div class="landing-nav-cta">
                        <a href="{{ route('login') }}" class="btn btn-ghost">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-gold">Daftar</a>
                    </div>
                </nav>
            </header>

            <main class="landing-main" role="main">
                @yield('content')
            </main>

            <footer class="landing-footer">
                <p class="muted">
                    © {{ now()->year }} SYAHDU. Dibangun untuk menemani perjalanan Ramadanmu.
                </p>
            </footer>
        </div>
    </body>
</html>
