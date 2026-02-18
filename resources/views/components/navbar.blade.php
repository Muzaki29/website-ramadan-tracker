@props(['showAuthLinks' => true])

<header class="w-full lg:max-w-4xl max-w-83.75 text-sm mb-6 not-has-[nav]:hidden">
    <div class="ramadan-header-bar">
        @php
            $brandUrl = auth()->check() ? route('dashboard') : route('landing');
        @endphp
        <a href="{{ $brandUrl }}" class="ramadan-brand ramadan-brand-link">
            <div class="ramadan-brand-orbit">
                <img
                    src="{{ asset('assets/brand/syahdu-logo.png') }}"
                    alt="Syahdu"
                    loading="lazy"
                    class="ramadan-brand-logo-image"
                >
            </div>
            <div class="ramadan-brand-copy">
                <span class="ramadan-brand-kicker">Sistem Yakin Amal Harian Dalam Ukhuwah</span>
                <span class="ramadan-brand-title">Syahdu</span>
            </div>
        </a>

        @if ($showAuthLinks && Route::has('login'))
            <nav class="ramadan-nav">
                @auth
                    <a href="{{ route('dashboard') }}" class="ramadan-nav-link">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="ramadan-nav-link">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="ramadan-nav-link">
                        Log in
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="ramadan-nav-cta">
                            Register
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </div>
</header>
