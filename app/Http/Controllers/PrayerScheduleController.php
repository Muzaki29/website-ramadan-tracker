<?php

namespace App\Http\Controllers;

use App\Services\PrayerTimeService;
use Illuminate\Http\Request;

class PrayerScheduleController extends Controller
{
    public function __construct(private PrayerTimeService $service)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $today = now()->startOfDay();

        $schedule = $this->service->forUserAndDate($user, $today);

        return view('dashboard.prayer-schedule', [
            'user' => $user,
            'schedule' => $schedule,
        ]);
    }
}
