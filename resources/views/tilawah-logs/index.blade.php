@extends('layouts.app')

@section('title', 'Log Tilawah • SYAHDU')

@section('content')
    <section class="ramadan-dashboard-grid">
        <x-card
            title="Log Tilawah"
            subtitle="Pantau progres tilawah Qur'anmu sepanjang Ramadan."
        >
            @if (session('success'))
                <div class="ramadan-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <ul class="ramadan-targets-list">
                @forelse ($logs as $log)
                    <li class="ramadan-target-item">
                        <div>
                            <p class="ramadan-target-label">
                                {{ $log->surah ?? 'Tilawah' }}
                            </p>
                            <p class="ramadan-target-foot">
                                {{ $log->pages }} halaman • {{ $log->date->format('d M Y') }}
                            </p>
                        </div>
                        <div class="ramadan-target-actions">
                            <a
                                href="{{ route('tilawah-logs.edit', $log) }}"
                                class="ramadan-button ramadan-button-ghost"
                            >
                                Edit
                            </a>
                            <form
                                method="POST"
                                action="{{ route('tilawah-logs.destroy', $log) }}"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="ramadan-button ramadan-button-ghost"
                                >
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="ramadan-target-empty">
                        Belum ada log tilawah. Mulai dengan beberapa halaman hari ini.
                    </li>
                @endforelse
            </ul>

            <div class="ramadan-pagination">
                {{ $logs->links() }}
            </div>
        </x-card>

        <x-card
            title="Tambah Log Tilawah"
            subtitle="Catat halaman tilawahmu agar progres lebih terasa."
        >
            <form method="POST" action="{{ route('tilawah-logs.store') }}" class="ramadan-target-form">
                @csrf
                <div class="ramadan-target-form-grid">
                    <input
                        type="text"
                        name="surah"
                        class="ramadan-input"
                        placeholder="Nama surah (opsional)"
                    >
                    <input
                        type="number"
                        min="0"
                        name="pages"
                        class="ramadan-input"
                        placeholder="Jumlah halaman"
                        required
                    >
                </div>
                <button type="submit" class="ramadan-button ramadan-button-primary interactive-lift">
                    Simpan log tilawah
                </button>
            </form>
        </x-card>
    </section>
@endsection

