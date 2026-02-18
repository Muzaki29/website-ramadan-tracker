@props([
    'value' => 0,
    'max' => 100,
    'label' => null,
    'caption' => null,
])

@php
    $safeMax = $max > 0 ? $max : 1;
    $percentage = max(0, min(100, round(($value / $safeMax) * 100)));
    $angle = (360 * $percentage) / 100;
@endphp

<div class="ramadan-progress-card interactive-lift">
    <div class="ramadan-progress-ring" style="--target-angle: {{ $angle }}deg;">
        <div class="ramadan-progress-ring-inner">
            <span class="ramadan-progress-number">{{ $percentage }}</span>
            <span class="ramadan-progress-label">%</span>
        </div>
    </div>
    <div class="ramadan-progress-meta">
        @if ($label)
            <p class="ramadan-progress-title">{{ $label }}</p>
        @endif
        @if ($caption)
            <p class="ramadan-progress-subtitle">
                {{ $caption }}
            </p>
        @endif
    </div>
</div>

