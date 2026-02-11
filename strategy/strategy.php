<?php

require_once 'market.php';
require_once 'indicators.php';

function generateSignal()
{
    $candles = getCandles(50);
    if (!$candles || count($candles) < 30) {
        return null;
    }

    // Extract close prices
    $closes = array_map(
        fn($c) => floatval($c['close']),
        $candles
    );

    // Indicators
    $emaFast = EMA($closes, 9);
    $emaSlow = EMA($closes, 21);
    $rsi     = RSI($closes, 14);

    $price = end($closes);

    // Strategy logic
    if ($emaFast > $emaSlow && $rsi < 70) {
        $type = 'BUY';
        $sl = $price - 0.0020;
        $tp = $price + 0.0040;
    } elseif ($emaFast < $emaSlow && $rsi > 30) {
        $type = 'SELL';
        $sl = $price + 0.0020;
        $tp = $price - 0.0040;
    } else {
        return null; // no trade
    }

    return [
        'pair'   => 'EURUSD',
        'type'   => $type,
        'entry'  => round($price, 5),
        'sl'     => round($sl, 5),
        'tp'     => round($tp, 5),
        'time'   => date('Y-m-d H:i:s'),
        'status' => 'OPEN'
    ];
}
