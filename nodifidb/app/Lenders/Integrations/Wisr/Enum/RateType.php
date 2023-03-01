<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self secured()
 * @method static self unsecured()
 * @method static bool isSecured(int|string $value = null)
 * @method static bool isUnsecured(int|string $value = null)
 */
class RateType extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'secured' => 'Secured',
            'unsecured' => 'Unsecured',
        ];
    }
}
