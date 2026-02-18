<?php

namespace App\Services;

use App\Models\DailyTarget;
use App\Models\User;
use Illuminate\Support\Carbon;

class DailyProgressService
{
    public function forUserAndDate(User $user, \DateTimeInterface $date): array
    {
        $carbonDate = $date instanceof Carbon ? $date : Carbon::instance($date);

        $targets = DailyTarget::query()
            ->where('user_id', $user->id)
            ->whereDate('date', $carbonDate)
            ->get(['amount', 'completed']);

        $totalTarget = (int) $targets->sum('amount');
        $totalCompleted = (int) $targets->sum('completed');

        if ($totalTarget <= 0) {
            return [
                'target' => 0,
                'completed' => 0,
                'percentage' => 0,
                'caption' => 'Belum ada target hari ini. Tambahkan satu untuk mulai.',
            ];
        }

        $percentage = (int) round(($totalCompleted / $totalTarget) * 100);

        return [
            'target' => $totalTarget,
            'completed' => min($totalCompleted, $totalTarget),
            'percentage' => max(0, min(100, $percentage)),
            'caption' => sprintf(
                '%d dari %d poin ibadah harian tercapai.',
                $totalCompleted,
                $totalTarget
            ),
        ];
    }
}

