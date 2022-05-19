<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self approved()
 * @method static self declined()
 * @method static self existing()
 * @method static self new()
 * @method static self withdrawn()
 *
 * @method static bool isApproved(int|string $value = null)
 * @method static bool isDeclined(int|string $value = null)
 * @method static bool isExisting(int|string $value = null)
 * @method static bool isNew(int|string $value = null)
 * @method static bool isWithdrawn(int|string $value = null)
 */
class MasterAgreementStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'approved' => 'Approved',
            'declined' => 'Declined',
            'existing' => 'Existing',
            'new' => 'New',
            'withdrawn' => 'Withdrawn',
        ];
    }
}
