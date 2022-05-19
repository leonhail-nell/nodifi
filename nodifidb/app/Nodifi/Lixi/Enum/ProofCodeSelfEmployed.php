<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self financialStatement()
 * @method static self taxReturn()
 *
 * @method static bool isFinancialStatement(int|string $value = null)
 * @method static bool isTaxReturn(int|string $value = null)
 */
class ProofCodeSelfEmployed extends Enum
{
    protected static function values(): array
    {
        return [
            'financialStatement' => 'Financial Statement',
            'taxReturn' => 'Tax Return',
        ];
    }
}
