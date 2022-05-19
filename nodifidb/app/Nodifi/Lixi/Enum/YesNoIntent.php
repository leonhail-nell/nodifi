<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self futureIntent()
 * @method static self no()
 * @method static self yes()
 *
 * @method static bool isFutureIntent(int|string $value = null)
 * @method static bool isNo(int|string $value = null)
 * @method static bool isYes(int|string $value = null)
 */
class YesNoIntent extends Enum
{
    protected static function values(): array
    {
        return [
            'futureIntent' => 'Future Intent',
            'no' => 'No',
            'yes' => 'Yes',
        ];
    }
}
