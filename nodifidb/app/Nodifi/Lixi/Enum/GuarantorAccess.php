<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self fullAccess()
 * @method static self informationOnlyAccess()
 * @method static self noAccess()
 * @method static self transactingAccess()
 *
 * @method static bool isFullAccess(int|string $value = null)
 * @method static bool isInformationOnlyAccess(int|string $value = null)
 * @method static bool isNoAccess(int|string $value = null)
 * @method static bool isTransactingAccess(int|string $value = null)
 */
class GuarantorAccess extends Enum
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
