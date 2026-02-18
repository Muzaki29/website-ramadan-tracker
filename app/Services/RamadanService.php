<?php

namespace App\Services;

use Illuminate\Support\Carbon;

class RamadanService
{
    public function infoForDate(\DateTimeInterface $date): array
    {
        $carbon = $date instanceof Carbon ? $date->copy() : Carbon::instance($date);
        $start = Carbon::createFromFormat('Y-m-d', config('syahdu.ramadan.start_date'))->startOfDay();
        $days = (int) config('syahdu.ramadan.days');

        $end = $start->copy()->addDays($days - 1)->endOfDay();

        if ($carbon->lt($start) || $carbon->gt($end)) {
            return [
                'is_ramadan' => false,
                'day' => null,
                'is_last_ten' => false,
                'is_odd_night' => false,
                'is_potential_lailatul_qadar' => false,
                'label' => null,
            ];
        }

        $dayNumber = $start->diffInDays($carbon->startOfDay()) + 1;

        $isLastTen = $dayNumber > ($days - 10);

        $nightNumber = $dayNumber;
        $isOddNight = $nightNumber % 2 === 1;

        $isLailatulQadarCandidate = $isLastTen && $isOddNight;

        $label = 'Malam ke-'.$nightNumber;

        return [
            'is_ramadan' => true,
            'day' => $dayNumber,
            'is_last_ten' => $isLastTen,
            'is_odd_night' => $isOddNight,
            'is_potential_lailatul_qadar' => $isLailatulQadarCandidate,
            'label' => $label,
        ];
    }
}

