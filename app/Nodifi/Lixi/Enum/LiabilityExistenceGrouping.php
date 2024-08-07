<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self existingLiabilities()
 * @method static self existingAndProposedLiabilities()
 * @method static self proposedLiabilities()
 * @method static bool isExistingLiabilities(int|string $value = null)
 * @method static bool isExistingAndProposedLiabilities(int|string $value = null)
 * @method static bool isProposedLiabilities(int|string $value = null)
 */
class LiabilityExistenceGrouping extends Enum
{
    protected static function values(): array
    {
        return [
            'existingLiabilities' => 'Existing Liabilities',
            'existingAndProposedLiabilities' => 'Existing and Proposed Liabilities',
            'proposedLiabilities' => 'Proposed Liabilities',
        ];
    }
}
