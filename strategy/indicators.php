<?php

function EMA(array $prices, int $period)
{
    $k = 2 / ($period + 1);
    $ema = $prices[0];

    foreach ($prices as $price) {
        $ema = ($price * $k) + ($ema * (1 - $k));
    }
    return $ema;
}

function RSI(array $prices, int $period = 14)
{
    $gain = $loss = 0;

    for ($i = 1; $i <= $period; $i++) {
        $diff = $prices[$i] - $prices[$i - 1];
        if ($diff >= 0) $gain += $diff;
        else $loss += abs($diff);
    }

    if ($loss == 0) return 100;

    $rs = $gain / $loss;
    return 100 - (100 / (1 + $rs));
}
