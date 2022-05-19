<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self home()
 * @method static self work()
 *
 * @method static bool isHome(int|string $value = null)
 * @method static bool isWork(int|string $value = null)
 */
class ContactEmailType extends Enum
{
    protected static function values(): array
    {
        return [
            'home' => 'Home',
            'work' => 'Work',
        ];
    }
}
