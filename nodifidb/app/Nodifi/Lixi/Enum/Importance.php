<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self dontWant()
 * @method static self important()
 * @method static self notImportant()
 *
 * @method static bool isDontWant(int|string $value = null)
 * @method static bool isImportant(int|string $value = null)
 * @method static bool isNotImportant(int|string $value = null)
 */
class Importance extends Enum
{
    protected static function values(): array
    {
        return [
            'dontWant' => "Don't Want",
            'important' => 'Important',
            'notImportant' => 'Not Important',
        ];
    }
}
