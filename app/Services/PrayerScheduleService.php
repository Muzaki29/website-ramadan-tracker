<?php

namespace App\Services;

use App\Models\PrayerSchedule;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PrayerScheduleService
{
    public function forUserAndDate(User $user, \DateTimeInterface $date): array
    {
        $cacheKey = sprintf(
            'prayer-schedule:%d:%s',
            $user->id,
            $date->format('Y-m-d')
        );

        return Cache::remember($cacheKey, now()->addDay(), function () use ($user, $date) {
            $schedule = PrayerSchedule::query()
                ->where('user_id', $user->id)
                ->whereDate('date', $date)
                ->first();

            if ($schedule) {
                return [
                    'location' => $schedule->location ?? 'Lokasi tersimpan',
                    'times' => [
                        'subuh' => $schedule->fajr,
                        'dzuhur' => $schedule->dhuhr,
                        'ashar' => $schedule->asr,
                        'maghrib' => $schedule->maghrib,
                        'isya' => $schedule->isha,
                    ],
                ];
            }

            return $this->mockFromApiExample($user, $date);
        });
    }

    protected function mockFromApiExample(User $user, \DateTimeInterface $date): array
    {
        $location = 'Jakarta';

        try {
            $response = Http::timeout(3)->get('https://api.example.com/prayer-times', [
                'city' => $location,
                'date' => $date->format('Y-m-d'),
            ]);

            if ($response->ok()) {
                $data = $response->json();

                return [
                    'location' => $data['location'] ?? $location,
                    'times' => [
                        'subuh' => $data['times']['fajr'] ?? '04:35',
                        'dzuhur' => $data['times']['dhuhr'] ?? '11:58',
                        'ashar' => $data['times']['asr'] ?? '15:21',
                        'maghrib' => $data['times']['maghrib'] ?? '17:54',
                        'isya' => $data['times']['isha'] ?? '19:05',
                    ],
                ];
            }
        } catch (\Throwable $e) {
        }

        return [
            'location' => $location,
            'times' => [
                'subuh' => '04:35',
                'dzuhur' => '11:58',
                'ashar' => '15:21',
                'maghrib' => '17:54',
                'isya' => '19:05',
            ],
        ];
    }
}

