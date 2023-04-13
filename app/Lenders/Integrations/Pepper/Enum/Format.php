<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self standard()
 * @method static self nonStandard()
 * @method static self poBox()
 * @method static self gpoBox()
 * @method static self lockedBag()
 * @method static self privateBag()
 * @method static bool isStandard(int|string $value = null)
 * @method static bool isNonStandard(int|string $value = null)
 * @method static bool isPoBox(int|string $value = null)
 * @method static bool isGpoBox(int|string $value = null)
 * @method static bool isLockedBag(int|string $value = null)
 * @method static bool isPrivateBag(int|string $value = null)
 */
class Format extends BaseEnum
{
    protected static function values(): array
    {
        return [
            'standard' => 'Standard',
            'nonStandard' => 'Non Standard',
            'poBox' => 'PO Box',
            'gpoBox' => 'GPO Box',
            'lockedBag' => 'Locked Bag',
            'privateBag' => 'Private Bag',
        ];
    }
}
