<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self commExpress()
 * @method static self replacement()
 * @method static self balloonRvRefinance()
 * @method static self nonStreamline()
 * @method static bool isCommexpress(int|string $value = null)
 * @method static bool isReplacement(int|string $value = null)
 * @method static bool isBalloonrvrefinance(int|string $value = null)
 * @method static bool isNonstreamline(int|string $value = null)
 */
class CreditOption extends Enum
{
    protected static function values(): array
    {
        return [
            'commExpress' => 'COMM_EXPRESS',
            'replacement' => 'REPLACEMENT',
            'balloonRvRefinance' => 'BALLOON_RV_REFINANCE',
            'nonStreamline' => 'NON_STREAMLINE',
        ];
    }
}
