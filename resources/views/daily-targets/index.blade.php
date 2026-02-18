@extends('layouts.app')

@section('title', 'Target Ibadah • SYAHDU')

@section('content')
    <section class="ramadan-dashboard-grid">
        <x-card
            title="Target Ibadah Harian"
            subtitle="Kelola semua target ibadah harianmu."
        >
            @if (session('success'))
                <div class="ramadan-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="ramadan-targets">
                <ul class="ramadan-targets-list">
                    @forelse ($targets as $target)
                        <li class="ramadan-target-item">
                            <div>
                                <p class="ramadan-target-label">{{ $target->title }}</p>
                                <p class="ramadan-target-foot">
                                    {{ $target->completed }} dari {{ $target->amount }} {{ $target->unit }}
                                </p>
                                <p class="ramadan-target-foot">
                                    {{ $target->date->format('d M Y') }}
                                </p>
                            </div>
                            <div class="ramadan-target-actions">
                                <a
                                    href="{{ route('daily-targets.edit', $target) }}"
                                    class="ramadan-button ramadan-button-ghost"
                                >
                                    Edit
                                </a>
                                <form
                                    method="POST"
                                    action="{{ route('daily-targets.destroy', $target) }}"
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
                            Belum ada target. Tambahkan target harian untuk menjaga konsistensi ibadah.
                        </li>
                    @endforelse
                </ul>

                <div class="ramadan-pagination">
                    {{ $targets->links() }}
                </div>
            </div>
        </x-card>

        <x-card
            title="Tambah Target Baru"
            subtitle="Rencanakan ibadah harianmu dengan jelas."
        >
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
        </x-card>
    </section>
@endsection

