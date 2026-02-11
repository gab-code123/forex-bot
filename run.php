<?php

require 'telegram/telegram.php';
require 'strategy/strategy.php';
require 'strategy/tracker.php';

$config = require 'config/config.php';
$file = __DIR__ . '/data/signals.json';

$signals = file_exists($file)
    ? json_decode(file_get_contents($file), true) ?? []
    : [];

$last = end($signals);

// Cooldown
if ($last && (time() - strtotime($last['time'])) < ($config['cooldown_minutes'] * 60)) {
    exit;
}

$signal = generateSignal();
if (!$signal) exit;

$signals[] = $signal;
file_put_contents($file, json_encode($signals, JSON_PRETTY_PRINT));

$wr = winRate($signals);

$message = "📊 *FOREX SIGNAL*
Pair: `{$signal['pair']}`
Type: *{$signal['type']}*
Entry: `{$signal['entry']}`
SL: `{$signal['sl']}`
TP: `{$signal['tp']}`
Time: `{$signal['time']}`

📈 Win Rate: *{$wr}%*";

sendTelegram($message);
