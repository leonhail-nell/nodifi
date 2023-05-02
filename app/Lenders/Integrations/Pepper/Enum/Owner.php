<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self coBorrower()
 * @method static self joint()
 * @method static self primary()
 * @method static bool isCoBorrower(int|string $value = null)
 * @method static bool isJoint(int|string $value = null)
 * @method static bool isPrimary(int|string $value = null)
 */
class Owner extends BaseEnum
{
    protected static function values(): array
    {
        return [
            'coBorrower' => 'Co-borrower',
            'joint' => 'Joint',
            'primary' => 'Primary',
        ];
    }
}
