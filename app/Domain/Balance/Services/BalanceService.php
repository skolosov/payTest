<?php

namespace App\Domain\Balance\Services;

use App\Domain\Balance\Entities\BalanceResult;
use App\Domain\Balance\Entities\BalanceDTO;
use App\Domain\Balance\Repositories\EloquentBalanceRepository;
use Exception;

final readonly class BalanceService
{
    public function __construct(
        private EloquentBalanceRepository $repository,
    ) {
    }

    public function getBalance(int $userId): BalanceResult
    {
        return $this->repository->findByUser($userId);
    }

    public function credit(BalanceDTO $dto): BalanceResult
    {
        if ($this->repository->hasProcessedHash($dto->hash)) {
            $current = $this->repository->findByUserAndCurrency($dto->userId, $dto->currency);
            return $current ?? new BalanceResult($dto->userId, $dto->currency, '0');
        }

        $current = $this->repository->findByUserAndCurrency($dto->userId, $dto->currency);
        $currentBalance = $current !== null ? $current->balance : '0';
        $newBalance = bcadd($currentBalance, $dto->amount, 18);

        $this->repository->save($dto->userId, $dto->currency, $newBalance);
        $this->repository->recordTransaction($dto->userId, $dto->currency, 'credit', $dto->amount, $dto->hash);

        return new BalanceResult($dto->userId, $dto->currency, $newBalance);
    }

    /**
     * @throws Exception
     */
    public function debit(BalanceDTO $dto): BalanceResult {
        if ( $this->repository->hasProcessedHash($dto->hash)) {
            $current = $this->repository->findByUserAndCurrency($dto->userId, $dto->currency);
            if ($current === null) {
                throw new Exception('Balance not found for idempotent debit.');
            }
            return $current;
        }

        $current = $this->repository->findForUpdate($dto->userId, $dto->currency);
        $currentBalance = $current->balance;

        $newBalance = bcsub($currentBalance, $dto->amount, 18);
        $this->repository->save($dto->userId, $dto->currency, $newBalance);
        $this->repository->recordTransaction($dto->userId, $dto->currency, 'debit', $dto->amount, $dto->hash);

        return new BalanceResult($dto->userId, $dto->currency, $newBalance);
    }
}

