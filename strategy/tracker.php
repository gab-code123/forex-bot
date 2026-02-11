<?php

function winRate(array $signals)
{
    $wins = $losses = 0;

    foreach ($signals as $s) {
        if ($s['status'] === 'WIN') $wins++;
        if ($s['status'] === 'LOSS') $losses++;
    }

    $total = $wins + $losses;
    return $total ? round(($wins / $total) * 100, 2) : 0;
}
