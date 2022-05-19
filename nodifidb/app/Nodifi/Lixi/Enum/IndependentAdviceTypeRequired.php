<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self financialAdvice()
 * @method static self financialAndLegalAdvice()
 * @method static self legalAdvice()
 *
 * @method static bool isFinancialAdvice(int|string $value = null)
 * @method static bool isFinancialAndLegalAdvice(int|string $value = null)
 * @method static bool isLegalAdvice(int|string $value = null)
 */
class IndependentAdviceTypeRequired extends Enum
{
    protected static function values(): array
    {
        return [
            'financialAdvice' => 'Financial Advice',
            'financialAndLegalAdvice' => 'Financial and Legal Advice',
            'legalAdvice' => 'Legal Advice',
        ];
    }
}
