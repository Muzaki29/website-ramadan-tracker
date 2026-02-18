<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', config('app.name', 'SYAHDU') . ' • Auth')</title>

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
    <body class="ramadan-body">
        <div class="ramadan-shell">
            @include('components.navbar', ['showAuthLinks' => false])

            <div class="ramadan-auth-frame" role="main">
                <div class="auth-logo-block">
                    <div class="auth-logo-circle">
                        <img
                            src="{{ asset('assets/brand/syahdu-logo.png') }}"
                            alt="Syahdu"
                            loading="lazy"
                            class="auth-logo-image"
                        >
                    </div>
                    <p class="auth-logo-tagline">
                        SYAHDU — Sistem Yakin Amal Harian Dalam Ukhuwah
                    </p>
                </div>

                @yield('content')
            </div>
        </div>
    </body>
</html>
