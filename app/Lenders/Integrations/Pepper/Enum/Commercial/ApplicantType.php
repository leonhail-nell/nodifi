<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Commercial;

use Spatie\Enum\Enum;

/**
 * @method static self entity()
 * @method static self individual()
 * @method static bool isEntity(int|string $value = null)
 * @method static bool isIndividual(int|string $value = null)
 */
class ApplicantType extends Enum
{
    protected static function values(): array
    {
        return [
            'entity' => 'Entity',
            'individual' => 'Individual',
        ];
    }
}
