<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self financed()
 * @method static self upfront()
 * @method static bool isFinanced(int|string $value = null)
 * @method static bool isUpfront(int|string $value = null)
 */
class EstablishmentFeeOccurrence extends Enum
{
    protected static function values(): array
    {
        return [
            'financed' => 'Financed',
            'upfront' => 'Upfront',
        ];
    }
}
