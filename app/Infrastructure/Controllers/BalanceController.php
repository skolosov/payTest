<?php

namespace App\Infrastructure\Controllers;

use App\Application\Balance\Action\CreditBalanceAction;
use App\Application\Balance\Action\DebitBalanceAction;
use App\Application\Balance\Action\GetBalanceAction;
use App\Domain\Balance\Entities\BalanceDTO;
use App\Http\Controllers\Controller;
use App\Infrastructure\Exceptions\ApiException;
use App\Infrastructure\Requests\BalanceRequest;
use App\Infrastructure\Responses\BalanceResponse;
use Illuminate\Http\JsonResponse;
use Throwable;

final class BalanceController extends Controller
{
    public function __construct(
        private readonly CreditBalanceAction $creditAction,
        private readonly DebitBalanceAction $debitAction,
        private readonly GetBalanceAction $getBalanceAction,
    ) {
    }

    public function balance(int $userId): JsonResponse
    {
        try {
            $balance = $this->getBalanceAction->execute($userId);

            return BalanceResponse::fromBalance($balance);
        } catch (Throwable $e) {
            throw new ApiException(
                message: $e->getMessage(),
                code: $e->getCode(),
                previous: $e
            );
        }
    }

    public function credit(BalanceRequest $request): JsonResponse
    {

        try {
            $request->validated();
            $balance = $this->creditAction->execute(
                BalanceDTO::fromRequest($request)
            );

            return BalanceResponse::fromBalance($balance);
        } catch (Throwable $e) {
            throw new ApiException(
                message: $e->getMessage(),
                code: $e->getCode(),
                previous: $e
            );
        }
    }

    public function debit(BalanceRequest $request): JsonResponse
    {
        try {
            $balance = $this->debitAction->execute(
                BalanceDTO::fromRequest($request)
            );

            return BalanceResponse::fromBalance($balance);
        } catch (Throwable $e) {
            throw new ApiException(
                message: $e->getMessage(),
                code: $e->getCode(),
                previous: $e
            );
        }
    }
}
