@extends('layouts.app')

@section('title', 'Edit Catatan Ramadan • SYAHDU')

@section('content')
    <section class="ramadan-dashboard-grid">
        <x-card
            title="Edit Catatan"
            subtitle="Perbarui refleksi Ramadanmu."
        >
            <form
                method="POST"
                action="{{ route('notes.update', $note) }}"
                class="ramadan-notes-form"
            >
                @csrf
                @method('PUT')

                <input
                    type="text"
                    name="content"
                    class="ramadan-input"
                    value="{{ old('content', $note->content) }}"
                    required
                >
                <button type="submit" class="ramadan-button ramadan-button-primary interactive-lift">
                    Simpan perubahan
                </button>
            </form>
        </x-card>
    </section>
@endsection

