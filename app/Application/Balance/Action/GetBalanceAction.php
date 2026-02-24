<?php

namespace App\Application\Balance\Action;

use App\Domain\Balance\Entities\BalanceResult;
use App\Domain\Balance\Services\BalanceService;

class GetBalanceAction
{
    public function __construct(
        private BalanceService $balanceService
    )
    {
    }

    public function execute(int $userId): BalanceResult
    {
        return $this->balanceService->getBalance($userId);
    }
}
