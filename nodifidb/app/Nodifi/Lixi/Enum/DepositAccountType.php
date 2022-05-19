<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self standard()
 * @method static self termDeposit()
 * @method static self transactional()
 *
 * @method static bool isStandard(int|string $value = null)
 * @method static bool isTermDeposit(int|string $value = null)
 * @method static bool isTransactional(int|string $value = null)
 */
class DepositAccountType extends Enum
{
    protected static function values(): array
    {
        return [
            'standard' => 'Standard',
            'termDeposit' => 'Term Deposit',
            'transactional' => 'Transactional',
        ];
    }
}
