@extends('layouts.app')

@section('title', 'Edit Target Ibadah • SYAHDU')

@section('content')
    <section class="ramadan-dashboard-grid">
        <x-card
            title="Edit Target Ibadah"
            subtitle="Perbarui target sesuai progres ibadahmu."
        >
            <form
                method="POST"
                action="{{ route('daily-targets.update', $target) }}"
                class="ramadan-target-form"
            >
                @csrf
                @method('PUT')

                <div class="ramadan-target-form-grid">
                    <input
                        type="text"
                        name="title"
                        class="ramadan-input"
                        value="{{ old('title', $target->title) }}"
                        required
                    >
                    <input
                        type="number"
                        min="1"
                        name="amount"
                        class="ramadan-input"
                        value="{{ old('amount', $target->amount) }}"
                        required
                    >
                    <input
                        type="number"
                        min="0"
                        name="completed"
                        class="ramadan-input"
                        value="{{ old('completed', $target->completed) }}"
                        required
                    >
                    <input
                        type="text"
                        name="unit"
                        class="ramadan-input"
                        value="{{ old('unit', $target->unit) }}"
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

