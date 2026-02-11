<?php

function getCandles($limit = 50)
{
    $config = require __DIR__ . '/../config/config.php';

    $url = "https://api.twelvedata.com/time_series?"
        . "symbol={$config['pair']}"
        . "&interval={$config['timeframe']}"
        . "&outputsize={$limit}"
        . "&apikey={$config['market_api_key']}";

    $response = @file_get_contents($url);
    if (!$response) return null;

    $data = json_decode($response, true);
    if (!isset($data['values'])) return null;

    // Oldest → newest
    return array_reverse($data['values']);
}
