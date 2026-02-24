<?php

namespace App\Domain\Balance\Entities;

use App\Infrastructure\Requests\BalanceRequest;

final readonly class BalanceDTO
{
    public function __construct(
        public int $userId,
        public string $amount,
        public string $currency,
        public string $hash,
    ) {
    }

    public static function fromRequest(BalanceRequest $request): self
    {
        return new self(
            userId: (int) $request->validated('user_id'),
            amount: $request->validated('amount'),
            currency: $request->validated('currency'),
            hash: $request->validated('hash'),
        );
    }
}
