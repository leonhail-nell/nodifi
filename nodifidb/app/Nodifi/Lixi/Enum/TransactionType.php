<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self credit()
 * @method static self debit()
 *
 * @method static bool isCredit(int|string $value = null)
 * @method static bool isDebit(int|string $value = null)
 */
class TransactionType extends Enum
{
    protected static function values(): array
    {
        return [
            'credit' => 'Credit',
            'debit' => 'Debit',
        ];
    }
}
