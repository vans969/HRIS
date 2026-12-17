<?php

function eafBucket(float $eaf): int
{
    if ($eaf > 99.98) return 1;
    if ($eaf >= 99.73) return 2;
    if ($eaf >= 92.92) return 3;
    if ($eaf >= 50.00) return 4;
    return 5;
}

function reBucket(float $re): int
{
    if ($re > 99.73) return 1;
    if ($re >= 99.18) return 2;
    if ($re >= 96.52) return 3;
    if ($re >= 76.87) return 4;
    return 5;
}

function powerPlantMatrix(float $eaf, float $re): array
{
    $e = eafBucket($eaf);
    $r = reBucket($re);

    /*
     MATRIX STATUS (REFERENCE)
     r\e | 1 | 2 | 3 | 4 | 5
     -----------------------
      1  | E | E | G | M | C
      2  | E | G | G | M | C
      3  | G | G | M | P | C
      4  | M | M | P | P | C
      5  | C | C | C | C | C
    */

    $matrix = [
        1 => [ // RE > 99.73%
            1 => 'Excellent',
            2 => 'Excellent',
            3 => 'Good',
            4 => 'Moderate',
            5 => 'Critical',
        ],
        2 => [ // RE 99.18 – 99.73%
            1 => 'Excellent',
            2 => 'Excellent', // 🔥 FIX DI SINI
            3 => 'Good',
            4 => 'Moderate',
            5 => 'Critical',
        ],
        3 => [ // RE 96.52 – 99.18%
            1 => 'Good',
            2 => 'Good',
            3 => 'Moderate',
            4 => 'Poor',
            5 => 'Critical',
        ],
        4 => [ // RE 76.87 – 96.52%
            1 => 'Moderate',
            2 => 'Moderate',
            3 => 'Poor',
            4 => 'Poor',
            5 => 'Critical',
        ],
        5 => [ // RE < 76.87%
            1 => 'Critical',
            2 => 'Critical',
            3 => 'Critical',
            4 => 'Critical',
            5 => 'Critical',
        ],
    ];


    $colors = [
        'Excellent' => '#27D07D',
        'Good'      => '#6BCF63',
        'Moderate'  => '#FFD600',
        'Poor'      => '#FF9F1C',
        'Critical'  => '#E63946',
    ];

    $label = $matrix[$r][$e];

    return [
        'label'       => $label,
        'color'       => $colors[$label],
        'eaf_bucket'  => $e,
        're_bucket'   => $r,
    ];
}


function plantHealthStatus(float $score): array
{
    if ($score > 95) {
        $label = 'Excellent';
    } elseif ($score >= 85) {
        $label = 'Good';
    } elseif ($score >= 70) {
        $label = 'Moderate';
    } elseif ($score >= 50) {
        $label = 'Poor';
    } else {
        $label = 'Critical';
    }

    $colors = [
        'Excellent' => '#27D07D',
        'Good'      => '#6BCF63',
        'Moderate'  => '#FFD600',
        'Poor'      => '#FF9F1C',
        'Critical'  => '#E63946',
    ];

    return [
        'label' => $label,
        'color' => $colors[$label] ?? '#FFFFFF',
    ];
}
