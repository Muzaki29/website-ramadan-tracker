@extends('layouts.app')

@section('title', 'Catatan Ramadan • SYAHDU')

@section('content')
    <section class="ramadan-dashboard-grid">
        <x-card
            title="Catatan Ramadan"
            subtitle="Kumpulkan refleksi dan rasa syukur selama Ramadan."
        >
            @if (session('success'))
                <div class="ramadan-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <ul class="ramadan-notes-list">
                @forelse ($notes as $note)
                    <li class="ramadan-note-item">
                        <p class="ramadan-note-content">{{ $note->content }}</p>
                        <p class="ramadan-note-foot">
                            {{ $note->date?->format('d M Y') ?? '' }}
                        </p>
                        <div class="ramadan-target-actions">
                            <a
                                href="{{ route('notes.edit', $note) }}"
                                class="ramadan-button ramadan-button-ghost"
                            >
                                Edit
                            </a>
                            <form
                                method="POST"
                                action="{{ route('notes.destroy', $note) }}"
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
                        Belum ada catatan. Mulai tulis satu kalimat syukur hari ini.
                    </li>
                @endforelse
            </ul>

            <div class="ramadan-pagination">
                {{ $notes->links() }}
            </div>
        </x-card>

        <x-card
            title="Catatan Baru"
            subtitle="Tulis niat, doa, atau pelajaran hari ini."
        >
            <form method="POST" action="{{ route('notes.store') }}" class="ramadan-notes-form">
                @csrf
                <input
                    type="text"
                    name="content"
                    class="ramadan-input"
                    placeholder="Tulis catatan singkat..."
                    required
                >
                <button type="submit" class="ramadan-button ramadan-button-primary interactive-lift">
                    Simpan catatan
                </button>
            </form>
        </x-card>
    </section>
@endsection

