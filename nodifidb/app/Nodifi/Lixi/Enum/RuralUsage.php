<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self incomeProducing()
 * @method static self other()
 * @method static self ruralLife()
 * @method static self ruralResidential()
 *
 * @method static bool isIncomeProducing(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isRuralLife(int|string $value = null)
 * @method static bool isRuralResidential(int|string $value = null)
 */
class RuralUsage extends Enum
{
    protected static function values(): array
    {
        return [
            'incomeProducing' => 'Income Producing',
            'other' => 'Other',
            'ruralLife' => 'Rural Life',
            'ruralResidential' => 'Rural Residential',
        ];
    }
}
