<?php

namespace App\Infrastructure\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class BalanceRequest extends FormRequest
{
    private const ALLOWED_CURRENCIES = ['BTC', 'ETH', 'USDT', 'USDC'];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|integer|exists:users,id',
            'amount' => 'required|string|regex:/^\d+(\.\d+)?$/',
            'currency' => 'required|string|in:' . implode(',', self::ALLOWED_CURRENCIES),
            'hash' => 'string|max:255',
        ];
    }

    /**
     * @throws ValidationException
     */
    protected function passedValidation(): void
    {
        if (bccomp($this->validated('amount'), '0', 18) <= 0) {
            throw ValidationException::withMessages(['amount' => ['Amount must be greater than zero.']]);
        }

        if ($this->filled('hash')) {
            $plain = sprintf(
                '%d:%s:%s',
                $this->validated('user_id'),
                $this->validated('currency'),
                $this->validated('amount'),
            );

            if (!Hash::check($plain, $this->validated('hash'))) {
                throw ValidationException::withMessages(['hash' => ['Invalid hash.']]);
            }
        }
    }
}
