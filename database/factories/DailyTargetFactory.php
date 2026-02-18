<?php

namespace Database\Factories;

use App\Models\DailyTarget;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DailyTargetFactory extends Factory
{
    protected $model = DailyTarget::class;

    public function definition(): array
    {
        $presets = [
            [
                'title' => 'Shalat 5 waktu',
                'amount' => 5,
                'unit' => 'waktu',
            ],
            [
                'title' => 'Tilawah 1 juz',
                'amount' => 20,
                'unit' => 'halaman',
            ],
            [
                'title' => 'Sedekah harian',
                'amount' => 1,
                'unit' => 'kali',
            ],
            [
                'title' => 'Dzikir pagi dan petang',
                'amount' => 2,
                'unit' => 'sesi',
            ],
        ];

        $preset = $presets[array_rand($presets)];

        $completed = $this->faker->numberBetween(0, $preset['amount']);

        return [
            'user_id' => User::factory(),
            'date' => now()->toDateString(),
            'title' => $preset['title'],
            'amount' => $preset['amount'],
            'completed' => $completed,
            'unit' => $preset['unit'],
        ];
    }
}

