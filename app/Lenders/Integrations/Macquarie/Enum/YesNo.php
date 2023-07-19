<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self yes()
 * @method static self no()
 * @method static bool isYes(int|string $value = null)
 * @method static bool isNo(int|string $value = null)
 */
class YesNo extends Enum
{
    protected static function values(): array
    {
        return [
            'yes' => 'YES',
            'no' => 'NO',
        ];
    }
}
