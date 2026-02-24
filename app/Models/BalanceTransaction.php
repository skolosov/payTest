<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string $currency
 * @property string $type
 * @property int $amount
 * @property string $hash
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class BalanceTransaction extends Model
{
    protected $table = 'balance_transactions';

    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'currency',
        'type',
        'amount',
        'hash',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:18',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
