<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Consumer;

use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self CAI()
 * @method static self CCI()
 * @method static self EMW()
 * @method static self GI()
 * @method static self MB()
 * @method static bool isCAI(int|string $value = null)
 * @method static bool isCCI(int|string $value = null)
 * @method static bool isEMW(int|string $value = null)
 * @method static bool isGI(int|string $value = null)
 * @method static bool isMB(int|string $value = null)
 */
class InsuranceType extends BaseEnum
{
    protected static function labels()
    {
        return [
            'CAI' => 'Comprehensive Asset Insurance',
            'CCI' => 'Consumer Credit Insurance',
            'EMW' => 'Extended Manufacturers Warranty',
            'GI' => 'GAP Insurance',
            'MB' => 'Mechanical Breakdown',
        ];
    }
}
