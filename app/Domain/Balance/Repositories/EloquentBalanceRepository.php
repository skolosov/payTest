<?php

namespace App\Domain\Balance\Repositories;

use App\Domain\Balance\Entities\BalanceResult;
use App\Models\BalanceTransaction;
use App\Models\UserCryptoBalance;

final class EloquentBalanceRepository
{
    private const ALLOWED_CURRENCIES = ['BTC', 'ETH', 'USDT', 'USDC'];

    public function findByUser(int $userId): BalanceResult
    {
        $balance = UserCryptoBalance::query()
            ->where('user_id', $userId)
            ->firstOrFail();

        return $this->toResult($balance);
    }

    public function findByUserAndCurrency(int $userId, string $currency): ?BalanceResult
    {
        $model = UserCryptoBalance::query()
            ->where('user_id', $userId)
            ->where('currency', $currency)
            ->first();

        return $model ? $this->toResult($model) : null;
    }

    public function findForUpdate(int $userId, string $currency): ?BalanceResult
    {
        $model = UserCryptoBalance::query()
            ->where('user_id', $userId)
            ->where('currency', $currency)
            ->lockForUpdate()
            ->first();

        return $model ? $this->toResult($model) : null;
    }

    public function save(int $userId, string $currency, string $balance): void
    {
        $model = UserCryptoBalance::query()
            ->firstOrNew([
                'user_id' => $userId,
                'currency' => $currency,
            ]);
        $model->balance = $balance;
        $model->save();
    }

    public function hasProcessedHash(string $hash): bool
    {
        return BalanceTransaction::query()
            ->where('hash', $hash)
            ->exists();
    }

    public function recordTransaction(
        int $userId,
        string $currency,
        string $type,
        string $amount,
        ?string $hash = null
    ): void {
        BalanceTransaction::query()->create([
            'user_id' => $userId,
            'currency' => $currency,
            'type' => $type,
            'amount' => $amount,
            'hash' => $hash,
        ]);
    }

    public function isCurrencyAllowed(string $currency): bool
    {
        return \in_array($currency, self::ALLOWED_CURRENCIES, true);
    }

    private function toResult(UserCryptoBalance $model): BalanceResult
    {
        return new BalanceResult(
            userId: (int) $model->user_id,
            currency: $model->currency,
            balance: (string) $model->balance,
        );
    }
}
