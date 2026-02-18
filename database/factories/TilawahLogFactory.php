<?php

namespace Database\Factories;

use App\Models\TilawahLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TilawahLogFactory extends Factory
{
    protected $model = TilawahLog::class;

    public function definition(): array
    {
        $surah = $this->faker->randomElement([
            'Al-Fatihah',
            'Al-Baqarah',
            'Ali Imran',
            'An-Nisa',
            'Al-Maidah',
            'Al-Anam',
        ]);

        return [
            'user_id' => User::factory(),
            'date' => $this->faker->dateTimeThisMonth()->format('Y-m-d'),
            'surah' => $surah,
            'pages' => $this->faker->numberBetween(0, 30),
        ];
    }
}

