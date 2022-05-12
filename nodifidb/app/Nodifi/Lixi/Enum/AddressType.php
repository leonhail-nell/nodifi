<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self standard()
 * @method static self nonStandard()
 * @method static self dxBox()
 * @method static self poBoxOrBag()
 *
 * @method static bool isStandard(int|string $value = null)
 * @method static bool isNonStandard(int|string $value = null)
 * @method static bool isDxBox(int|string $value = null)
 * @method static bool isPoBoxOrBag(int|string $value = null)
 */
class AddressType extends Enum
{
    protected static function values(): array
    {
        return [
            'dxBox' => 'DX Box',
            'poBoxOrBag' => 'PO Box or Bag',
            'nonStandard' => 'Non Standard',
        ];
    }
}
