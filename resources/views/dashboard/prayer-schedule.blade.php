@extends('layouts.app')

@section('title', 'Jadwal Shalat • SYAHDU')

@section('content')
    <section class="ramadan-dashboard-grid">
        <x-card
            title="Jadwal Shalat Hari Ini"
            subtitle="{{ $schedule['location'] ?? 'Lokasi tidak tersedia' }}"
        >
            @if(isset($schedule['next']))
                <div class="ramadan-next-prayer">
                    <p class="ramadan-metric-label">Waktu shalat berikutnya</p>
                    <p class="ramadan-metric-value">
                        {{ ucfirst($schedule['next']['name']) }}
                        •
                        {{ $schedule['next']['time']->format('H:i') }}
                    </p>
                </div>
            @endif
            <ul class="ramadan-schedule-grid">
                @foreach ($schedule['times'] ?? [] as $name => $time)
                    <li class="ramadan-schedule-item">
                        <span class="ramadan-schedule-label">{{ ucfirst($name) }}</span>
                        <span class="ramadan-schedule-time">{{ $time }}</span>
                    </li>
                @endforeach
            </ul>
        </x-card>
    </section>
@endsection
