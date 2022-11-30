<?php

namespace App\Nodifi\Serviceability\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self partnered()
 * @method static self single()
 *
 * @method static bool isPartnered(int_string $value = null)
 * @method static bool isSingle(int|string $value = null)
 */
class RelationshipStatus extends Enum
{
    protected static function labels(): array
    {
        return static::values();
    }

    protected static function values(): array
    {
        return [
            'partnered' => 'Partnered',
            'single' => 'Single',
        ];
    }
}
