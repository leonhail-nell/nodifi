<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self laptop()
 * @method static self other()
 * @method static self smartPhone()
 * @method static self tablet()
 * @method static self wearableDevice()
 *
 * @method static self isLaptop(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isSmartPhone(int|string $value = null)
 * @method static self isTablet(int|string $value = null)
 * @method static self isWearableDevice(int|string $value = null)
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
