<?php

namespace App\Services;

use App\Models\PrayerSchedule;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PrayerTimeService
{
    public function forUserAndDate(User $user, \DateTimeInterface $date): array
    {
        $carbonDate = $date instanceof Carbon ? $date : Carbon::instance($date);

        $city = config('syahdu.prayer.city');
        $country = config('syahdu.prayer.country');
        $method = config('syahdu.prayer.method');

        $cacheKey = sprintf(
            'prayer-times:%s:%s:%s:%s',
            $city,
            $country,
            $carbonDate->format('Y-m-d'),
            $method
        );

        return Cache::remember($cacheKey, now()->addDay(), function () use ($user, $carbonDate, $city, $country, $method) {
            $fromDatabase = $this->fromDatabase($user, $carbonDate);

            if ($fromDatabase !== null) {
                return $this->formatWithNextPrayer($fromDatabase, $carbonDate);
            }

            $fromApi = $this->fromApi($city, $country, $carbonDate, $method);

            if ($fromApi !== null) {
                return $this->formatWithNextPrayer($fromApi, $carbonDate);
            }

            $fallback = $this->fallback($carbonDate);

            return $this->formatWithNextPrayer($fallback, $carbonDate);
        });
    }

    protected function fromDatabase(User $user, Carbon $date): ?array
    {
        $schedule = PrayerSchedule::query()
            ->where('user_id', $user->id)
            ->whereDate('date', $date)
            ->first();

        if (! $schedule) {
            return null;
        }

        return [
            'source' => 'database',
            'location' => $schedule->location ?: config('syahdu.prayer.city'),
            'date' => $date->toImmutable(),
            'times' => [
                'subuh' => $schedule->fajr,
                'dzuhur' => $schedule->dhuhr,
                'ashar' => $schedule->asr,
                'maghrib' => $schedule->maghrib,
                'isya' => $schedule->isha,
            ],
        ];
    }

    protected function fromApi(string $city, string $country, Carbon $date, int $method): ?array
    {
        try {
            $response = Http::timeout(5)->get('https://api.aladhan.com/v1/timingsByCity', [
                'city' => $city,
                'country' => $country,
                'method' => $method,
                'date' => $date->format('d-m-Y'),
            ]);

            if (! $response->ok()) {
                return null;
            }

            $data = $response->json('data');

            if (! is_array($data)) {
                return null;
            }

            $timings = $data['timings'] ?? [];

            return [
                'source' => 'api',
                'location' => $city.', '.$country,
                'date' => $date->toImmutable(),
                'times' => [
                    'subuh' => $timings['Fajr'] ?? null,
                    'dzuhur' => $timings['Dhuhr'] ?? null,
                    'ashar' => $timings['Asr'] ?? null,
                    'maghrib' => $timings['Maghrib'] ?? null,
                    'isya' => $timings['Isha'] ?? null,
                ],
            ];
        } catch (\Throwable) {
            return null;
        }
    }

    protected function fallback(Carbon $date): array
    {
        $location = config('syahdu.prayer.city').', '.config('syahdu.prayer.country');

        return [
            'source' => 'fallback',
            'location' => $location,
            'date' => $date->toImmutable(),
            'times' => [
                'subuh' => '04:35',
                'dzuhur' => '11:58',
                'ashar' => '15:21',
                'maghrib' => '17:54',
                'isya' => '19:05',
            ],
        ];
    }

    protected function formatWithNextPrayer(array $data, Carbon $date): array
    {
        $times = $data['times'];

        $parsed = [];

        foreach ($times as $key => $time) {
            if (! $time) {
                continue;
            }

            $parsed[$key] = Carbon::parse($time, config('app.timezone'))
                ->setDate(
                    $date->year,
                    $date->month,
                    $date->day
                );
        }

        $now = now();

        $order = ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'];
        $next = null;

        foreach ($order as $name) {
            if (! isset($parsed[$name])) {
                continue;
            }

            if ($parsed[$name]->greaterThan($now)) {
                $next = [
                    'name' => $name,
                    'time' => $parsed[$name],
                ];

                break;
            }
        }

        if ($next === null && isset($parsed['subuh'])) {
            $next = [
                'name' => 'subuh',
                'time' => $parsed['subuh']->copy()->addDay(),
            ];
        }

        $display = [];

        foreach ($parsed as $name => $time) {
            $display[$name] = $time->format('H:i');
        }

        return [
            'source' => $data['source'],
            'location' => $data['location'],
            'date' => $data['date'],
            'times' => $display,
            'next' => $next,
        ];
    }
}

