@extends('layouts.app')

@section('title', 'Dashboard • SYAHDU')

@section('content')
    <section class="ramadan-dashboard-grid">
        <x-card
            title="Assalamualaikum, {{ $user->name ?? 'Sahabat Ramadan' }}"
            subtitle="Semoga malam ini penuh keberkahan dan ibadah yang khusyuk."
        >
            <div class="ramadan-greeting-body">
                <div class="ramadan-greeting-meta">
                    <p class="ramadan-metric-label">Malam Ramadan</p>
                    <p class="ramadan-metric-value">
                        {{ $ramadanInfo['label'] ?? 'Di luar Ramadan' }}
                    </p>
                    <p class="ramadan-metric-foot">
                        {{ $todayFormatted }}
                    </p>
                    @if (($ramadanInfo['is_last_ten'] ?? false) && ($ramadanInfo['is_odd_night'] ?? false))
                        <span class="ramadan-badge ramadan-badge-gold">
                            Potensi Lailatul Qadar
                        </span>
                    @elseif($ramadanInfo['is_last_ten'] ?? false)
                        <span class="ramadan-badge">
                            10 malam terakhir
                        </span>
                    @endif
                </div>
                <div class="ramadan-greeting-actions">
                    <a href="#quick-ibadah" class="ramadan-button ramadan-button-primary interactive-lift">
                        Mulai ibadah malam ini
                    </a>
                    <a href="#catatan" class="ramadan-button ramadan-button-ghost interactive-lift">
                        + Catatan
                    </a>
                </div>
            </div>
        </x-card>

        <x-progress-ring
            :value="$progressDaily['percentage']"
            :max="100"
            label="Progress ibadah hari ini"
            :caption="$progressDaily['caption']"
        />

        <x-card
            title="Jadwal Shalat Hari Ini"
            subtitle="{{ $prayerSchedule['location'] ?? 'Lokasi tidak tersedia' }}"
        >
            <div class="ramadan-section-header">
                <span class="ramadan-section-label">Hari ini</span>
                <a
                    href="{{ route('prayer-schedules.index') }}"
                    class="ramadan-section-action"
                >
                    Lihat detail
                </a>
            </div>
            @if(isset($prayerSchedule['next']))
                <div class="ramadan-next-prayer">
                    <p class="ramadan-metric-label">Waktu shalat berikutnya</p>
                    <p class="ramadan-metric-value">
                        {{ ucfirst($prayerSchedule['next']['name']) }}
                        •
                        {{ $prayerSchedule['next']['time']->format('H:i') }}
                    </p>
                </div>
            @endif
            <ul class="ramadan-schedule-grid">
                @foreach ($prayerSchedule['times'] ?? [] as $name => $time)
                    <li class="ramadan-schedule-item">
                        <span class="ramadan-schedule-label">{{ ucfirst($name) }}</span>
                        <span class="ramadan-schedule-time">{{ $time }}</span>
                    </li>
                @endforeach
            </ul>
        </x-card>

        <x-card
            id="quick-ibadah"
            title="Target Ibadah Harian"
            subtitle="Atur target harianmu dan lihat apa yang sudah tercapai."
        >
            <div class="ramadan-section-header">
                <span class="ramadan-section-label">Ringkasan hari ini</span>
                <a
                    href="{{ route('daily-targets.index') }}"
                    class="ramadan-section-action"
                >
                    Kelola target
                </a>
            </div>

            <div class="ramadan-targets">
                <ul class="ramadan-targets-list">
                    @forelse ($dailyTargets as $target)
                        <li class="ramadan-target-item">
                            <div>
                                <p class="ramadan-target-label">{{ $target->title }}</p>
                                <p class="ramadan-target-foot">
                                    {{ $target->completed }} dari {{ $target->amount }} {{ $target->unit }}
                                </p>
                            </div>
                        </li>
                    @empty
                        <li class="ramadan-target-empty">
                            Belum ada target. Tambahkan target harian untuk menjaga konsistensi ibadah.
                        </li>
                    @endforelse
                </ul>

                <form method="POST" action="{{ route('daily-targets.store') }}" class="ramadan-target-form">
                    @csrf
                    <div class="ramadan-target-form-grid">
                        <input
                            type="text"
                            name="title"
                            class="ramadan-input"
                            placeholder="Contoh: Tilawah 6 halaman"
                            required
                        >
                        <input
                            type="number"
                            min="1"
                            name="amount"
                            class="ramadan-input"
                            placeholder="Jumlah"
                            required
                        >
                        <input
                            type="text"
                            name="unit"
                            class="ramadan-input"
                            placeholder="Unit (halaman, rakaat, dll.)"
                            required
                        >
                    </div>
                    <button type="submit" class="ramadan-button ramadan-button-primary interactive-lift">
                        Simpan target
                    </button>
                </form>
            </div>
        </x-card>

        <x-card
            title="Tilawah Hari Ini"
            subtitle="Catat dan lihat progres tilawah harianmu."
        >
            <div class="ramadan-section-header">
                <span class="ramadan-section-label">Tilawah</span>
                <a
                    href="{{ route('tilawah-logs.index') }}"
                    class="ramadan-section-action"
                >
                    Lihat semua
                </a>
            </div>
            <p class="ramadan-metric-foot">
                Kelola log tilawah secara lengkap di halaman Tilawah. Mulai dari mencatat halaman, juz,
                hingga memantau progres selama Ramadan.
            </p>
            <div class="ramadan-greeting-actions">
                <a
                    href="{{ route('tilawah-logs.create') }}"
                    class="ramadan-button ramadan-button-primary interactive-lift"
                >
                    Tambah log tilawah
                </a>
            </div>
        </x-card>

        <x-card
            id="catatan"
            title="Catatan Malam Ini"
            subtitle="Tulis niat, rasa syukur, atau doa khusus malam ini."
        >
            <div class="ramadan-section-header">
                <span class="ramadan-section-label">Refleksi</span>
                <a
                    href="{{ route('notes.index') }}"
                    class="ramadan-section-action"
                >
                    Lihat semua
                </a>
            </div>
            <form method="POST" action="{{ route('notes.store') }}" class="ramadan-notes-form">
                @csrf
                <input
                    type="text"
                    name="content"
                    class="ramadan-input"
                    placeholder="Tulis catatan singkat..."
                    required
                >
                <button type="submit" class="ramadan-button ramadan-button-ghost interactive-lift">
                    Simpan catatan
                </button>
            </form>

            <ul class="ramadan-notes-list">
                @forelse ($notes as $note)
                    <li class="ramadan-note-item">
                        <p class="ramadan-note-content">{{ $note->content }}</p>
                        <p class="ramadan-note-foot">
                            {{ $note->created_at?->format('H:i') ?? '' }}
                        </p>
                    </li>
                @empty
                    <li class="ramadan-target-empty">
                        Belum ada catatan. Mulai dengan satu kalimat syukur malam ini.
                    </li>
                @endforelse
            </ul>
        </x-card>

        <x-card
            title="Doa Pilihan Malam Ini"
            subtitle="Doa pendek untuk menemani malam Ramadanmu."
        >
            <details class="ramadan-dua-block">
                <summary class="ramadan-dua-toggle">
                    Buka doa pilihan malam ini
                </summary>
                <div class="ramadan-dua-body">
                    <p class="ramadan-metric-label">
                        Doa Lailatul Qadar
                    </p>
                    <p class="ramadan-dua-arabic">
                        اَللّٰهُمَّ إِنَّكَ عَفُوٌّ تُحِبُّ الْعَفْوَ فَاعْفُ عَنِّي
                    </p>
                    <p class="ramadan-metric-foot">
                        “Ya Allah, Engkau Maha Pemaaf dan mencintai maaf, maka maafkanlah aku.”
                    </p>
                </div>
            </details>
        </x-card>

        <x-card
            title="Ringkasan Mingguan"
            subtitle="Rata-rata progres ibadah pekan ini."
        >
            <p class="ramadan-metric-label">
                Rata-rata pekan ini
            </p>
            <p class="ramadan-metric-value">
                {{ $progressWeekly['average'] ?? 0 }}%
            </p>
        </x-card>

        <x-card
            title="Ringkasan Bulanan"
            subtitle="Rata-rata progres ibadah bulan ini."
        >
            <p class="ramadan-metric-label">
                Rata-rata bulan ini
            </p>
            <p class="ramadan-metric-value">
                {{ $progressMonthly['average'] ?? 0 }}%
            </p>
            @if($progressDaily['streak_consistent_3_days'] ?? false)
                <span class="ramadan-badge ramadan-badge-gold">
                    Badge: Konsisten 3 hari
                </span>
            @endif
        </x-card>
    </section>
@endsection
