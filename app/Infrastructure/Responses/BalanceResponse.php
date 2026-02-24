<?php

namespace App\Infrastructure\Responses;

use App\Domain\Balance\Entities\BalanceResult;
use Illuminate\Http\JsonResponse;

final class BalanceResponse
{
    public static function fromBalance(BalanceResult $balance): JsonResponse
    {
        return response()->json([
            'balance' => $balance->balance(),
            'currency' => $balance->currency(),
            'user_id' => $balance->userId(),
        ]);
    }
}
