@extends('layouts.app')

@section('title', 'Tambah Log Tilawah • SYAHDU')

@section('content')
    <section class="ramadan-dashboard-grid">
        <x-card
            title="Tambah Log Tilawah"
            subtitle="Catat bacaan Qur'anmu hari ini."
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

