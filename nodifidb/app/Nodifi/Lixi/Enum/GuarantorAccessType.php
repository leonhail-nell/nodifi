<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self fullAccess()
 * @method static self informationOnlyAccess()
 * @method static self noAccess()
 * @method static self transactingAccess()
 *
 * @method static self isFullAccess(int|string $value = null)
 * @method static self isInformationOnlyAccess(int|string $value = null)
 * @method static self isNoAccess(int|string $value = null)
 * @method static self isTransactingAccess(int|string $value = null)
 */
class GuarantorAccessType extends Enum
{
    protected static function values(): array
    {
        return [
            'fullAccess' => 'Full Access',
            'informationOnlyAccess' => 'Information Only Access',
            'noAccess' => 'No Access',
            'transactingAccess' => 'Transacting Access',
        ];
    }
}
