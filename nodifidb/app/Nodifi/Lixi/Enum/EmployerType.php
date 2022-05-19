<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self private()
 * @method static self public()
 *
 * @method static bool isPrivate(int|string $value = null)
 * @method static bool isPublic(int|string $value = null)
 */
class EmployerType extends Enum
{
    protected static function values(): array
    {
        return [
            'private' => 'Private',
            'public' => 'Public',
        ];
    }
}
