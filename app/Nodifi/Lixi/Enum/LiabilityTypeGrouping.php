<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self allLiabilityTypes()
 * @method static self nonRevolvingLiabilityTypes()
 * @method static self revolvingLiabilityTypes()
 * @method static bool isAllLiabilityTypes(int|string $value = null)
 * @method static bool isNonRevolvingLiabilityTypes(int|string $value = null)
 * @method static bool isRevolvingLiabilityTypes(int|string $value = null)
 */
class LiabilityTypeGrouping extends Enum
{
    protected static function values(): array
    {
        return [
            'allLiabilityTypes' => 'All Liability Types',
            'nonRevolvingLiabilityTypes' => 'Non Revolving Liability Types',
            'revolvingLiabilityTypes' => 'Revolving Liability Types',
        ];
    }
}
