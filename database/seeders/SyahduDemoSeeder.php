<?php

namespace Database\Seeders;

use App\Models\DailyTarget;
use App\Models\Note;
use App\Models\TilawahLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class SyahduDemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->first() ?? User::factory()->create([
            'name' => 'SYAHDU Demo',
            'email' => 'demo@syahdu.app',
        ]);

        $today = Carbon::now()->startOfDay();

        $targets = [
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

        foreach ($targets as $target) {
            DailyTarget::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'date' => $today->toDateString(),
                    'title' => $target['title'],
                ],
                [
                    'amount' => $target['amount'],
                    'completed' => random_int(0, $target['amount']),
                    'unit' => $target['unit'],
                ]
            );
        }

        TilawahLog::factory()
            ->count(10)
            ->create([
                'user_id' => $user->id,
            ]);

        $notes = [
            'Hari ini berhasil menjaga shalat tepat waktu.',
            'Tilawah terasa lebih khusyuk setelah sahur.',
            'Belajar menahan emosi saat lapar dan lelah.',
            'Sedekah kecil untuk masjid lingkungan.',
            'Ingin lebih banyak qiyam di 10 malam terakhir.',
        ];

        foreach ($notes as $content) {
            Note::query()->create([
                'user_id' => $user->id,
                'date' => $today->copy()->subDays(random_int(0, 10))->toDateString(),
                'content' => $content,
            ]);
        }
    }
}

