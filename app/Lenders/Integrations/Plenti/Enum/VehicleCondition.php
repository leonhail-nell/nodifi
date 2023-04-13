<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self new()
 * @method static self used()
 * @method static bool isNew(int|string $value = null)
 * @method static bool isUsed(int|string $value = null)
 */
class VehicleCondition extends Enum
{
    protected static function values(): array
    {
        return [
            'new' => 'New',
            'used' => 'Used',
        ];
    }
}
