<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self previous()
 * @method static self primary()
 * @method static self secondary()
 *
 * @method static self isPrevious(int|string $value = null)
 * @method static self isPrimary(int|string $value = null)
 * @method static self isSecondary(int|string $value = null)
 */
class EmploymentStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'previous' => 'Previous',
            'primary' => 'Primary',
            'secondary' => 'Secondary',
        ];
    }
}
