<?php

function sendTelegram($message)
{
    $config = require __DIR__ . '/../config/config.php';

    $url = "https://api.telegram.org/bot{$config['telegram_token']}/sendMessage";

    $data = [
        'chat_id' => $config['telegram_chat_id'],
        'text' => $message,
        'parse_mode' => 'Markdown'
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_RETURNTRANSFER => true
    ]);

    curl_exec($ch);
    curl_close($ch);
}
