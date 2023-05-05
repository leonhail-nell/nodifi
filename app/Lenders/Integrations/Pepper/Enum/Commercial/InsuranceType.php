<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Commercial;

use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self BCI()
 * @method static self CAI()
 * @method static self EMW()
 * @method static self GI()
 * @method static self MB()
 * @method static bool isBCI(int|string $value = null)
 * @method static bool isCAI(int|string $value = null)
 * @method static bool isEMW(int|string $value = null)
 * @method static bool isGI(int|string $value = null)
 * @method static bool isMB(int|string $value = null)
 */
class InsuranceType extends BaseEnum
{
    protected static function labels()
    {
        return [
            'BCI' => 'Business Credit Insurance',
            'CAI' => 'Comprehensive Asset Insurance',
            'EMW' => 'Extended Manufacturers Warranty',
            'GI' => 'GAP Insurance',
            'MB' => 'Mechanical Breakdown',
        ];
    }
}
