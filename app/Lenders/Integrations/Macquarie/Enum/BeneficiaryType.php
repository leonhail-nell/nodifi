<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self class()
 * @method static self individual()
 * @method static bool isClass(int|string $value = null)
 * @method static bool isIndividual(int|string $value = null)
 */
class BeneficiaryType extends Enum
{
    protected static function values(): array
    {
        return [
            'class' => 'CLASS',
            'individual' => 'INDIVIDUAL',
        ];
    }
}
