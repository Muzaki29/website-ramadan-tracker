@extends('layouts.app')

@section('title', 'Edit Log Tilawah • SYAHDU')

@section('content')
    <section class="ramadan-dashboard-grid">
        <x-card
            title="Edit Log Tilawah"
            subtitle="Perbarui catatan tilawahmu."
        >
            <form
                method="POST"
                action="{{ route('tilawah-logs.update', $log) }}"
                class="ramadan-target-form"
            >
                @csrf
                @method('PUT')

                <div class="ramadan-target-form-grid">
                    <input
                        type="text"
                        name="surah"
                        class="ramadan-input"
                        value="{{ old('surah', $log->surah) }}"
                    >
                    <input
                        type="number"
                        min="0"
                        name="pages"
                        class="ramadan-input"
                        value="{{ old('pages', $log->pages) }}"
                        required
                    >
                </div>

                <button type="submit" class="ramadan-button ramadan-button-primary interactive-lift">
                    Simpan perubahan
                </button>
            </form>
        </x-card>
    </section>
@endsection

