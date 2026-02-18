@props([
    'title' => null,
    'subtitle' => null,
])

<section class="ramadan-metric-card interactive-lift ramadan-card card-mobile ramadan-reveal">
    @if ($title || $subtitle)
        <header class="ramadan-card-header">
            @if ($title)
                <h2 class="ramadan-card-title">{{ $title }}</h2>
            @endif
            @if ($subtitle)
                <p class="ramadan-card-subtitle">{{ $subtitle }}</p>
            @endif
        </header>
    @endif

    <div class="ramadan-card-body">
        {{ $slot }}
    </div>
</section>
