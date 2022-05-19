<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self bank()
 * @method static self buildingSociety()
 * @method static self creditUnion()
 * @method static self mortgageManager()
 * @method static self mutualBank()
 * @method static self nonBankLender()
 *
 * @method static bool isBank(int|string $value = null)
 * @method static bool isBuildingSociety(int|string $value = null)
 * @method static bool isCreditUnion(int|string $value = null)
 * @method static bool isMortgageManager(int|string $value = null)
 * @method static bool isMutualBank(int|string $value = null)
 * @method static bool isNonBankLender(int|string $value = null)
 */
class BusinessChannelType extends Enum
{
    protected static function values(): array
    {
        return [
            'bank' => 'Bank',
            'buildingSociety' => 'Building Society',
            'creditUnion' => 'Credit Union',
            'mortgageManager' => 'Mortgage Manager',
            'mutualBank' => 'Mutual Bank',
            'nonBankLender' => 'Non Bank Lender',
        ];
    }
}
