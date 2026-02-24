<?php

namespace App\Domain\Balance\Entities;

final readonly class BalanceResult
{
    public function __construct(
        public int $userId,
        public string $currency,
        public string $balance,
    ) {
    }

    public function userId(): int
    {
        return $this->userId;
    }

    public function currency(): string
    {
        return $this->currency;
    }

    public function balance(): string
    {
        return $this->balance;
    }
}
