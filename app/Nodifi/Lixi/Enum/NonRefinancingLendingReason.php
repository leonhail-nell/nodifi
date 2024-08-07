<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self businessPurpose()
 * @method static bool isBusinessPurpose(int|string $value = null)
 */
class NonRefinancingLendingReason extends Enum
{
    protected static function values(): array
    {
        return [
            'businessPurpose' => 'Business Purpose',
        ];
    }
}
