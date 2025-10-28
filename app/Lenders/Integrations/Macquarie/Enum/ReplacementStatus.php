<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self additional()
 * @method static self replacement()
 * @method static bool isAdditional(int|string $value = null)
 * @method static bool isReplacement(int|string $value = null)
 */
class ReplacementStatus extends BaseEnum
{
    protected static function values(): array
    {
        return [
            'additional' => 'ADDITIONAL',
            'replacement' => 'REPLACEMENT',
        ];
    }
}
