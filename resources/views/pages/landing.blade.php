@extends('layouts.public')

@section('title', 'SYAHDU • Ramadan Habit SaaS')

@section('content')
    <section class="landing-hero" id="hero">
        <div class="landing-hero-copy">
            <p class="landing-eyebrow">Ramadan Tracker • 1447 H</p>
            <h1 class="landing-title section-title">
                Satu dashboard tenang untuk semua progres ibadah Ramadanmu.
            </h1>
            <p class="landing-subtitle muted">
                SYAHDU membantu kamu melacak shalat, tilawah, sedekah, dan catatan hati
                dalam tampilan yang rapi seperti SaaS modern, tanpa rasa berat.
            </p>

            <div class="landing-cta-row">
                <a href="{{ route('register') }}" class="btn btn-gold">
                    Mulai Sekarang
                </a>
                <a href="{{ route('login') }}" class="btn btn-ghost">
                    Masuk
                </a>
            </div>

            <div class="landing-social-proof">
                <span class="landing-pill">Didesain untuk Ramadan solo dan bareng komunitas</span>
                <span class="landing-proof-text muted">
                    Fokus pada konsistensi harian, bukan angka yang membuat cemas.
                </span>
            </div>
        </div>

        <div class="landing-hero-preview glass">
            <div class="landing-hero-header">
                <span class="landing-badge">Preview Dashboard SYAHDU</span>
                <span class="landing-caption muted">Tampilan sesungguhnya akan lebih kaya data setelah login.</span>
            </div>

            <div class="landing-hero-grid">
                <div class="landing-hero-progress">
                    <div class="landing-progress-ring">
                        <div class="landing-progress-ring-inner">
                            <span class="landing-progress-number">72%</span>
                            <span class="landing-progress-label muted">Target harian tercapai</span>
                        </div>
                    </div>
                    <div class="landing-progress-meta">
                        <p class="landing-progress-title">Ringkasan ibadah hari ini</p>
                        <p class="landing-progress-subtitle muted">
                            Shalat fardhu lengkap, tilawah 10 halaman, sedekah kecil yang konsisten.
                        </p>
                    </div>
                </div>

                <div class="landing-hero-side">
                    <div class="landing-chip-row">
                        <span class="landing-chip">Jakarta • Maghrib 17:56</span>
                        <span class="landing-chip landing-chip-soft">Berikutnya: Isya 19:05</span>
                    </div>
                    <div class="landing-card mini glass">
                        <p class="landing-card-title">10 Malam Terakhir</p>
                        <p class="landing-card-text muted">
                            Malam ini ganjil. Nyalakan niat terbaikmu, jadwalkan qiyam dan tilawah.
                        </p>
                    </div>
                    <div class="landing-card mini glass">
                        <p class="landing-card-title">Catatan syukur</p>
                        <p class="landing-card-text muted">
                            “Hari ini lebih tenang membaca Al‑Qur'an setelah Subuh.”
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-section" id="fitur">
        <div class="landing-section-header">
            <h2 class="section-title">Fitur yang fokus pada kualitas ibadah</h2>
            <p class="muted">
                Semua yang kamu butuhkan untuk menjaga ritme Ramadan dari awal sampai akhir
                dalam satu tempat yang simpel.
            </p>
        </div>

        <div class="landing-feature-grid">
            <article class="glass landing-feature-card">
                <h3 class="landing-feature-title">Jadwal Shalat Real‑time</h3>
                <p class="landing-feature-text muted">
                    Jadwal shalat terintegrasi API Aladhan, lengkap dengan highlight waktu berikutnya.
                </p>
            </article>

            <article class="glass landing-feature-card">
                <h3 class="landing-feature-title">Target Harian Ibadah</h3>
                <p class="landing-feature-text muted">
                    Tetapkan target shalat, tilawah, dzikir, dan sedekah dengan progres yang mudah dibaca.
                </p>
            </article>

            <article class="glass landing-feature-card">
                <h3 class="landing-feature-title">Tracker Tilawah Qur'an</h3>
                <p class="landing-feature-text muted">
                    Catat halaman atau juz yang sudah dibaca dan lihat progresmu sepanjang bulan.
                </p>
            </article>

            <article class="glass landing-feature-card">
                <h3 class="landing-feature-title">Catatan Refleksi Ramadan</h3>
                <p class="landing-feature-text muted">
                    Simpan momen syukur, doa, dan insight harian agar Ramadan ini lebih bermakna.
                </p>
            </article>
        </div>
    </section>

    <section class="landing-section" id="preview">
        <div class="landing-section-header">
            <h2 class="section-title">Preview tampilan dashboard</h2>
            <p class="muted">
                Ini hanyalah cuplikan. Setelah login, setiap kartu akan berisi data real dari perjalanan ibadahmu.
            </p>
        </div>

        <div class="landing-preview-grid">
            <div class="glass landing-preview-card">
                <p class="landing-card-title">Timeline harian</p>
                <p class="landing-card-text muted">
                    Lihat ringkasan shalat, tilawah, dan catatan dalam satu garis waktu yang rapi.
                </p>
            </div>
            <div class="glass landing-preview-card">
                <p class="landing-card-title">Badge konsistensi</p>
                <p class="landing-card-text muted">
                    Dapatkan badge ketika kamu konsisten selama beberapa hari berturut‑turut.
                </p>
            </div>
            <div class="glass landing-preview-card">
                <p class="landing-card-title">Fokus 10 malam terakhir</p>
                <p class="landing-card-text muted">
                    Mode khusus untuk malam‑malam terakhir Ramadan dengan penanda malam ganjil.
                </p>
            </div>
        </div>
    </section>

    <section class="landing-section" id="tentang">
        <div class="landing-section-header">
            <h2 class="section-title">Dibangun untuk Ramadan yang lebih syahdu</h2>
            <p class="muted">
                SYAHDU berarti Sistem Yakin Amal Harian Dalam Ukhuwah. Aplikasi ini dirancang agar
                kamu bisa fokus pada niat, konsistensi, dan rasa kebersamaan, bukan sekadar angka.
            </p>
        </div>

        <div class="landing-about-grid">
            <div class="glass landing-about-card">
                <p class="landing-card-title">Mulai gratis</p>
                <p class="landing-card-text muted">
                    Cukup buat akun dan mulai melacak ibadahmu hari ini. Tidak perlu kartu kredit.
                </p>
            </div>
            <div class="glass landing-about-card">
                <p class="landing-card-title">Ringan dan aman</p>
                <p class="landing-card-text muted">
                    Dibangun di atas Laravel modern dengan fokus pada performa dan keamanan data.
                </p>
            </div>
        </div>

        <div class="landing-section-cta">
            <a href="{{ route('register') }}" class="btn btn-gold">
                Daftar dan mulai perjalanan Ramadanmu
            </a>
            <a href="{{ route('login') }}" class="btn btn-ghost">
                Sudah punya akun? Masuk
            </a>
        </div>
    </section>
@endsection

