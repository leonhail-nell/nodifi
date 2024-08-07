<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self DXBox()
 * @method static self nonStandard()
 * @method static self POBoxOrBag()
 * @method static self standard()
 * @method static bool isDXBox(int|string $value = null)
 * @method static bool isNonStandard(int|string $value = null)
 * @method static bool isPOBoxOrBag(int|string $value = null)
 * @method static bool isStandard(int|string $value = null)
 */
class AddressType extends Enum
{
    protected static function values(): array
    {
        return [
            'DXBox' => 'DX Box',
            'nonStandard' => 'Non Standard',
            'POBoxorBag' => 'PO Box or Bag',
            'standard' => 'Standard',
        ];
    }
}
