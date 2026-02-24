<?php

use App\Infrastructure\Controllers\BalanceController;
use Illuminate\Support\Facades\Route;

Route::get('/balance/{id}', [BalanceController::class, 'balance']);
Route::post('/balance/credit', [BalanceController::class, 'credit']);
Route::post('/balance/debit', [BalanceController::class, 'debit']);
