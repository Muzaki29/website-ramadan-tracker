<?php

namespace App\Http\Controllers;

use App\Models\DailyTarget;
use App\Models\Note;
use App\Services\PrayerTimeService;
use App\Services\ProgressService;
use App\Services\RamadanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use function now;
use function view;

class DashboardController extends Controller
{
    public function __construct(
        private ProgressService $progressService,
        private PrayerTimeService $prayerTimeService,
        private RamadanService $ramadanService
    ) {
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $today = \now()->startOfDay();
        $todayFormatted = $today->translatedFormat('l, d F Y');

        $dailyTargets = DailyTarget::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->orderBy('created_at', 'asc')
            ->get();

        $notes = Note::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $ramadanInfo = $this->ramadanService->infoForDate($today);

        $progressDaily = $this->progressService->daily($user, $today);
        $progressWeekly = $this->progressService->weeklySummary($user, $today);
        $progressMonthly = $this->progressService->monthlySummary($user, $today);

        $prayerSchedule = $this->prayerTimeService->forUserAndDate($user, $today);

        return \view('dashboard.index', [
            'user' => $user,
            'todayFormatted' => $todayFormatted,
            'ramadanInfo' => $ramadanInfo,
            'dailyTargets' => $dailyTargets,
            'notes' => $notes,
            'progressDaily' => $progressDaily,
            'progressWeekly' => $progressWeekly,
            'progressMonthly' => $progressMonthly,
            'prayerSchedule' => $prayerSchedule,
        ]);
    }
}
