<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self no()
 * @method static self partial()
 * @method static self yes()
 * @method static bool isNo(int|string $value = null)
 * @method static bool isPartial(int|string $value = null)
 * @method static bool isYes(int|string $value = null)
 */
class ClearingFromOtherSource extends Enum
{
    protected static function values(): array
    {
        return [
            'no' => 'No',
            'partial' => 'Partial',
            'yes' => 'Yes',
        ];
    }
}
