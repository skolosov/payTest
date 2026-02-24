<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('balance:get', function () {
    $host = config('app.url');

    $response = Http::acceptJson()->get("{$host}/api/balance/1");

    dump($response->json());
})->purpose('Send credit request to API and dump result');

Artisan::command('balance:credit', function () {
    $host = config('app.url');

    $userId = 1;
    $amount = "10.00";
    $currency="BTC";

    $body = [
        'user_id' => $userId,
        'amount' => $amount,
        'currency' => $currency,
        'hash' => Hash::make("{$userId}:{$currency}:{$amount}")
    ];

    $response = Http::acceptJson()->post("{$host}/api/balance/credit" , $body);

    dump($response->json());
})->purpose('Send credit request to API and dump result');

Artisan::command('balance:debit', function () {
    $host = config('app.url');

    $userId = 1;
    $amount = "8.0";
    $currency="BTC";

    $body = [
        'user_id' => $userId,
        'amount' => $amount,
        'currency' => $currency,
        'hash' =>  Hash::make("{$userId}:{$currency}:{$amount}"),
    ];

    $response = Http::acceptJson()->post("{$host}/api/balance/debit", $body);
    dump($response->json());
})->purpose('Send debit request to API and dump result');
