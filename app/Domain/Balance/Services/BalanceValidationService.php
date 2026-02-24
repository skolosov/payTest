<?php

namespace App\Domain\Balance\Services;

use App\Domain\Balance\Entities\BalanceDTO;
use App\Domain\Balance\Repositories\EloquentBalanceRepository;
use Exception;

final readonly class BalanceValidationService
{
    public function __construct(
        private EloquentBalanceRepository $repository,
    ) {
    }

    /**
     * @throws Exception
     */
    public function validate(BalanceDTO $dto): void
    {
        $this->validateAmountAndCurrency($dto->amount, $dto->currency);
    }

    /**
     * @throws Exception
     */
    private function validateAmountAndCurrency(string $amount, string $currency): void
    {
        if (bccomp($amount, '0', 18) <= 0) {
            throw new Exception('Amount must be greater than zero.');
        }

        if (!$this->repository->isCurrencyAllowed($currency)) {
            throw new Exception("Currency '{$currency}' is not allowed.");
        }
    }
}

