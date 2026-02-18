<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', config('app.name', 'SYAHDU'))</title>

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
            @include('components.navbar')

            <div class="ramadan-app-frame">
                @include('components.sidebar')

                <main class="ramadan-dashboard-main" role="main">
                    @yield('content')
                </main>
            </div>

            @php
                $mobileNavItems = [
                    ['label' => 'Dashboard', 'route' => 'dashboard'],
                    ['label' => 'Target', 'route' => 'daily-targets.index'],
                    ['label' => 'Tilawah', 'route' => 'tilawah-logs.index'],
                    ['label' => 'Notes', 'route' => 'notes.index'],
                    ['label' => 'Settings', 'route' => null],
                ];
            @endphp

            <nav class="ramadan-mobile-nav md:hidden" aria-label="Navigasi utama mobile">
                @foreach ($mobileNavItems as $item)
                    @php
                        $isLink = $item['route'] !== null;
                        $active = $isLink && request()->routeIs($item['route']);
                        $classes = 'ramadan-mobile-nav-item';
                        if ($active) {
                            $classes .= ' ramadan-mobile-nav-item-active';
                        }
                        if (! $isLink) {
                            $classes .= ' ramadan-mobile-nav-item-disabled';
                        }
                        $ariaCurrent = $active ? 'page' : null;
                    @endphp

                    @if ($isLink)
                        <a
                            href="{{ route($item['route']) }}"
                            class="{{ $classes }}"
                            @if ($ariaCurrent) aria-current="{{ $ariaCurrent }}" @endif
                        >
                            <span class="ramadan-mobile-nav-icon" aria-hidden="true"></span>
                            <span class="ramadan-mobile-nav-label">{{ $item['label'] }}</span>
                        </a>
                    @else
                        <button type="button" class="{{ $classes }}" disabled>
                            <span class="ramadan-mobile-nav-icon" aria-hidden="true"></span>
                            <span class="ramadan-mobile-nav-label">{{ $item['label'] }}</span>
                        </button>
                    @endif
                @endforeach
            </nav>
        </div>
    </body>
</html>
