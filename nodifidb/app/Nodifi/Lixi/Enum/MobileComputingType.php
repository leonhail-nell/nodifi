<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self laptop()
 * @method static self other()
 * @method static self smartPhone()
 * @method static self tablet()
 * @method static self wearableDevice()
 *
 * @method static bool isLaptop(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isSmartPhone(int|string $value = null)
 * @method static bool isTablet(int|string $value = null)
 * @method static bool isWearableDevice(int|string $value = null)
 */
class MobileComputingType extends Enum
{
    protected static function values(): array
    {
        return [
            'laptop' => 'Laptop',
            'other' => 'Other',
            'smartPhone' => 'Smart Phone',
            'tablet' => 'Tablet',
            'wearableDevice' => 'Wearable Device',
        ];
    }
}
