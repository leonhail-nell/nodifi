<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self ATOIncomeStatement()
 * @method static self companyFinancials()
 *
 * @method static bool isATOIncomeStatement(int|string $value = null)
 * @method static bool isCompanyFinancials(int|string $value = null)
 */
class IncomeDocumentationType extends Enum
{
    protected static function values(): array
    {
        return [
            'companyFinancials' => 'Company Financials',
        ];
    }
}
