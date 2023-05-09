<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self deFacto()
 * @method static self spouse()
 * @method static bool isDefacto(int|string $value = null)
 * @method static bool isSpouse(int|string $value = null)
 */
class RelationshipWithPrimaryIndividualApplicant extends Enum
{
    protected static function values(): array
    {
        return [
            'deFacto' => 'Defacto',
            'spouse' => 'Spouse',
        ];
    }
}
