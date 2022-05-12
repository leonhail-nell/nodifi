<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self allPresentandFutureAcquiredPropertiesWithExceptions()
 * @method static self allPresentandFutureAcquiredPropertiesWithoutExceptionn()
 * @method static self isAllPresentandFutureAcquiredPropertiesWithExceptions(int|string $value = null)
 * @method static self isAllPresentandFutureAcquiredPropertiesWithoutExceptionn(int|string $value = null)
 */
class GeneralSecurityAgreementType extends Enum
{
    protected static function values(): array
    {
        return [
            'allPresentandFutureAcquiredPropertiesWithExceptions' => 'All Present and Future Acquired Properties With Exceptions',
            'allPresentandFutureAcquiredPropertiesWithoutExceptions' => 'All Present and Future Acquired Properties Without Exceptions',
        ];
    }
}
