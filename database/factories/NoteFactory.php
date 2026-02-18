<?php

namespace Database\Factories;

use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NoteFactory extends Factory
{
    protected $model = Note::class;

    public function definition(): array
    {
        $samples = [
            'Hari ini terasa lebih dekat dengan Al-Qur\'an.',
            'Menjaga shalat tepat waktu membuat hati lebih tenang.',
            'Sedekah kecil, tapi semoga bernilai besar di sisi Allah.',
            'Berusaha menahan emosi dan lebih banyak dzikir.',
            'Ramadan kali ini ingin lebih fokus pada kualitas ibadah.',
        ];

        return [
            'user_id' => User::factory(),
            'date' => $this->faker->dateTimeThisMonth()->format('Y-m-d'),
            'content' => $this->faker->randomElement($samples),
        ];
    }
}

