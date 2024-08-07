<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self private()
 * @method static self public()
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
