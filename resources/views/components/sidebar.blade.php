@php
    $items = [
        ['label' => 'Dashboard', 'route' => 'dashboard'],
        ['label' => 'Jadwal Shalat', 'route' => 'prayer-schedules.index'],
        ['label' => 'Target Ibadah', 'route' => 'daily-targets.index'],
        ['label' => 'Tilawah', 'route' => 'tilawah-logs.index'],
        ['label' => 'Catatan', 'route' => 'notes.index'],
        ['label' => 'Settings', 'route' => null],
    ];
@endphp

<aside class="ramadan-sidebar" aria-label="Sidebar utama Vibe Ramadan">
    <nav class="ramadan-sidebar-nav">
        @foreach ($items as $item)
            @php
                $isLink = $item['route'] !== null;
                $active = $isLink && request()->routeIs($item['route']);
                $classes = 'ramadan-sidebar-link';
                if ($active) {
                    $classes .= ' ramadan-sidebar-link-active';
                }
            @endphp

            @if ($isLink)
                <a href="{{ route($item['route']) }}" class="{{ $classes }}">
                    <span class="ramadan-sidebar-bullet" aria-hidden="true"></span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @else
                <div class="{{ $classes }} ramadan-sidebar-link-disabled" aria-disabled="true">
                    <span class="ramadan-sidebar-bullet" aria-hidden="true"></span>
                    <span>{{ $item['label'] }}</span>
                </div>
            @endif
        @endforeach
    </nav>
</aside>

