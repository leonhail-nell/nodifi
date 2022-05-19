<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self demo()
 * @method static self new()
 * @method static self refurbished()
 * @method static self used()
 *
 * @method static bool isDemo(int|string $value = null)
 * @method static bool isNew(int|string $value = null)
 * @method static bool isRefurbished(int|string $value = null)
 * @method static bool isUsed(int|string $value = null)
 */
class Condition extends Enum
{
    protected static function values(): array
    {
        return [
            'demo' => 'Demo',
            'new' => 'New',
            'refurbished' => 'Refurbished',
            'used' => 'Used',
        ];
    }
}
