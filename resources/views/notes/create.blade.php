@extends('layouts.app')

@section('title', 'Tambah Catatan Ramadan • SYAHDU')

@section('content')
    <section class="ramadan-dashboard-grid">
        <x-card
            title="Tambah Catatan Ramadan"
            subtitle="Simpan momen dan pelajaran berhargamu."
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

