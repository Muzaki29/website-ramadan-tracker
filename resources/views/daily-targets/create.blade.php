@extends('layouts.app')

@section('title', 'Tambah Target Ibadah • SYAHDU')

@section('content')
    <section class="ramadan-dashboard-grid">
        <x-card
            title="Tambah Target Ibadah"
            subtitle="Susun target ibadah harian agar lebih terarah."
        >
            <form method="POST" action="{{ route('daily-targets.store') }}" class="ramadan-target-form">
                @csrf
                <div class="ramadan-target-form-grid">
                    <input
                        type="text"
                        name="title"
                        class="ramadan-input"
                        placeholder="Contoh: Qiyam 4 rakaat"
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
                        placeholder="Unit (rakaat, halaman, dll.)"
                        required
                    >
                </div>
                <button type="submit" class="ramadan-button ramadan-button-primary interactive-lift">
                    Simpan target
                </button>
            </form>
        </x-card>
    </section>
@endsection

