<?php

require 'telegram/telegram.php';
require 'strategy/strategy.php';

$signal = generateSignal();

if (!$signal) {
    exit('No signal');
}

$signalFile = __DIR__ . '/data/signals.json';

/* ============================
   LOAD PREVIOUS SIGNALS
============================ */
$previousSignals = [];

if (file_exists($signalFile)) {
    $data = json_decode(file_get_contents($signalFile), true);

    // If old format (single signal), convert to array
    if (isset($data['pair'])) {
        $previousSignals = [$data];
    }
    // If correct format (array of signals)
    elseif (is_array($data)) {
        $previousSignals = $data;
    }
}

/* ============================
   GET LAST SIGNAL
============================ */
$lastSignal = end($previousSignals);

/* ============================
   COOLDOWN LOGIC (ADD HERE 👇)
============================ */
$cooldownMinutes = 1;

if ($lastSignal) {
    $lastTime = strtotime($lastSignal['time']);
    if (time() - $lastTime < ($cooldownMinutes * 60)) {
        exit('Cooldown active');
    }
}

/* ============================
   SAVE NEW SIGNAL
============================ */
$previousSignals[] = $signal;

file_put_contents(
    $signalFile,
    json_encode($previousSignals, JSON_PRETTY_PRINT)
);

/* ============================
   PREPARE MESSAGE
============================ */
$message = "
📊 FOREX SIGNAL
Pair: {$signal['pair']}
Type: {$signal['type']}
Entry: {$signal['entry']}
SL: {$signal['sl']}
TP: {$signal['tp']}
Time: {$signal['time']}
";

/* ============================
   SEND TELEGRAM
============================ */
sendTelegram($message);

echo "New signal sent";
