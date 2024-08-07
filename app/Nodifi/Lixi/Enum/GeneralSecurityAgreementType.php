<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self allPresentAndFutureAcquiredPropertiesWithExceptions()
 * @method static self allPresentAndFutureAcquiredPropertiesWithoutExceptions()
 * @method static bool isAllPresentAndFutureAcquiredPropertiesWithExceptions(int|string $value = null)
 * @method static bool isAllPresentAndFutureAcquiredPropertiesWithoutExceptions(int|string $value = null)
 */
class GeneralSecurityAgreementType extends Enum
{
    protected static function values(): array
    {
        return [
            'allPresentAndFutureAcquiredPropertiesWithExceptions' => 'All Present and Future Acquired Properties With Exceptions',
            'allPresentAndFutureAcquiredPropertiesWithoutExceptions' => 'All Present and Future Acquired Properties Without Exceptions',
        ];
    }
}
