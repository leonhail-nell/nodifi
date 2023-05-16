<?php

namespace App\Nodifi\Enum\Values;

use Spatie\Enum\Enum;

/**
 * @method static self twelve()
 * @method static self twentyFour()
 * @method static self thirtySix()
 * @method static self fortyEight()
 * @method static self sixty()
 * @method static self seventyTwo()
 * @method static self eightyFour()
 * @method static bool isTwelve(int|string $value = null)
 * @method static bool isTwentyFour(int|string $value = null)
 * @method static bool isThirtySix(int|string $value = null)
 * @method static bool isFortyEight(int|string $value = null)
 * @method static bool isSixty(int|string $value = null)
 * @method static bool isSeventyTwo(int|string $value = null)
 * @method static bool isEightyFour(int|string $value = null)
 */
class PreferredLoanTerm extends Enum
{
    protected static function values(): array
    {
        return [
            'twelve' => 12,
            'twentyFour' => 24,
            'thirtySix' => 36,
            'fortyEight' => 48,
            'sixty' => 60,
            'seventyTwo' => 72,
            'eightyFour' => 84,
        ];
    }
}
