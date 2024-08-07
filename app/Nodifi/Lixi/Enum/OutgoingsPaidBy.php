<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self owner()
 * @method static self tenant()
 * @method static bool isOwner(int|string $value = null)
 * @method static bool isTenant(int|string $value = null)
 */
class OutgoingsPaidBy extends Enum
{
    protected static function values(): array
    {
        return [
            'owner' => 'Owner',
            'tenant' => 'Tenant',
        ];
    }
}
