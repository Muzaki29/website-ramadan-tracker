<?php

return [
    'prayer' => [
        'city' => env('SYAHDU_PRAYER_CITY', 'Jakarta'),
        'country' => env('SYAHDU_PRAYER_COUNTRY', 'Indonesia'),
        'method' => (int) env('SYAHDU_PRAYER_METHOD', 2),
    ],

    'ramadan' => [
        'start_date' => env('SYAHDU_RAMADAN_START', now()->year.'-03-01'),
        'days' => (int) env('SYAHDU_RAMADAN_DAYS', 30),
    ],
];

