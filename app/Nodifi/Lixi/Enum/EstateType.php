<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self crown()
 * @method static self easementOnly()
 * @method static self feeSimple()
 * @method static self leasehold()
 * @method static self lifeEstate()
 * @method static self minerals()
 * @method static self other()
 * @method static self perpetualLeasehold()
 * @method static self remainderEstate()
 * @method static self shareTitle()
 * @method static bool isCrown(int|string $value = null)
 * @method static bool isEasementOnly(int|string $value = null)
 * @method static bool isFeeSimple(int|string $value = null)
 * @method static bool isLeasehold(int|string $value = null)
 * @method static bool isLifeEstate(int|string $value = null)
 * @method static bool isMinerals(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPerpetualLeasehold(int|string $value = null)
 * @method static bool isRemainderEstate(int|string $value = null)
 * @method static bool isShareTitle(int|string $value = null)
 */
class EstateType extends Enum
{
    protected static function values(): array
    {
        return [
            'crown' => 'Crown',
            'easementOnly' => 'Easement Only',
            'feeSimple' => 'Fee Simple',
            'leasehold' => 'Leasehold',
            'lifeEstate' => 'Life Estate',
            'minerals' => 'Minerals',
            'other' => 'Other',
            'perpetualLeasehold' => 'Perpetual Leasehold',
            'remainderEstate' => 'Remainder Estate',
            'shareTitle' => 'Share Title',
        ];
    }
}
