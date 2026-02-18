<?php

namespace App\Services;

use App\Models\DailyTarget;
use App\Models\TilawahLog;
use App\Models\User;
use Illuminate\Support\Carbon;

class ProgressService
{
    public function daily(User $user, \DateTimeInterface $date): array
    {
        $carbon = $date instanceof Carbon ? $date->copy()->startOfDay() : Carbon::instance($date)->startOfDay();

        $targets = DailyTarget::query()
            ->where('user_id', $user->id)
            ->whereDate('date', $carbon)
            ->get();

        $tilawahLogs = TilawahLog::query()
            ->where('user_id', $user->id)
            ->whereDate('date', $carbon)
            ->get();

        $targetCount = $targets->count();

        if ($targetCount === 0 && $tilawahLogs->isEmpty()) {
            return [
                'percentage' => 0,
                'caption' => 'Belum ada target atau tilawah hari ini. Tambahkan satu untuk mulai.',
                'components' => [],
                'streak_consistent_3_days' => false,
            ];
        }

        $sumAmount = $targets->sum('amount');
        $sumCompleted = $targets->sum('completed');

        $targetRatio = $sumAmount > 0 ? min(1, $sumCompleted / $sumAmount) : 0;

        $tilawahPagesToday = $tilawahLogs->sum('pages');

        $tilawahTarget = $targets
            ->first(function (DailyTarget $target) {
                $title = mb_strtolower($target->title);

                return str_contains($title, 'tilawah') || str_contains($title, 'qur');
            });

        $expectedTilawahPages = $tilawahTarget?->amount ?? 0;

        $tilawahRatio = $expectedTilawahPages > 0
            ? min(1, $tilawahPagesToday / $expectedTilawahPages)
            : 0;

        $components = [];
        $totalComponents = 0;
        $sumComponents = 0;

        if ($targetCount > 0) {
            $components['targets'] = $targetRatio;
            $sumComponents += $targetRatio;
            $totalComponents++;
        }

        if ($expectedTilawahPages > 0) {
            $components['tilawah'] = $tilawahRatio;
            $sumComponents += $tilawahRatio;
            $totalComponents++;
        }

        if ($totalComponents === 0) {
            $percentage = 0;
        } else {
            $percentage = (int) round(($sumComponents / $totalComponents) * 100);
        }

        $captionParts = [];

        if ($targetCount > 0) {
            $captionParts[] = $sumCompleted.' dari '.$sumAmount.' poin target harian tercapai';
        }

        if ($expectedTilawahPages > 0) {
            $captionParts[] = $tilawahPagesToday.' dari '.$expectedTilawahPages.' halaman tilawah';
        }

        $caption = $captionParts
            ? implode(' • ', $captionParts)
            : 'Progres harian tercatat.';

        return [
            'percentage' => $percentage,
            'caption' => $caption,
            'components' => $components,
            'streak_consistent_3_days' => $this->hasConsistentStreak($user, $carbon, 3, 70),
        ];
    }

    public function weeklySummary(User $user, \DateTimeInterface $date): array
    {
        $carbon = $date instanceof Carbon ? $date->copy() : Carbon::instance($date);

        $start = $carbon->copy()->startOfWeek();
        $end = $carbon->copy()->endOfWeek();

        $days = [];
        $sumPercentage = 0;
        $count = 0;

        $cursor = $start->copy();

        while ($cursor->lte($end)) {
            $daily = $this->daily($user, $cursor);

            $days[] = [
                'date' => $cursor->toDateString(),
                'percentage' => $daily['percentage'],
            ];

            $sumPercentage += $daily['percentage'];
            $count++;

            $cursor->addDay();
        }

        $average = $count > 0 ? (int) round($sumPercentage / $count) : 0;

        return [
            'range' => [
                'start' => $start->toDateString(),
                'end' => $end->toDateString(),
            ],
            'average' => $average,
            'days' => $days,
        ];
    }

    public function monthlySummary(User $user, \DateTimeInterface $date): array
    {
        $carbon = $date instanceof Carbon ? $date->copy() : Carbon::instance($date);

        $start = $carbon->copy()->startOfMonth();
        $end = $carbon->copy()->endOfMonth();

        $sumPercentage = 0;
        $count = 0;

        $cursor = $start->copy();

        while ($cursor->lte($end)) {
            $daily = $this->daily($user, $cursor);

            $sumPercentage += $daily['percentage'];
            $count++;

            $cursor->addDay();
        }

        $average = $count > 0 ? (int) round($sumPercentage / $count) : 0;

        return [
            'range' => [
                'start' => $start->toDateString(),
                'end' => $end->toDateString(),
            ],
            'average' => $average,
        ];
    }

    protected function hasConsistentStreak(User $user, Carbon $date, int $days, int $threshold): bool
    {
        $cursor = $date->copy()->startOfDay();

        for ($i = 0; $i < $days; $i++) {
            $daily = $this->daily($user, $cursor);

            if ($daily['percentage'] < $threshold) {
                return false;
            }

            $cursor->subDay();
        }

        return true;
    }
}

