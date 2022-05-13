<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self bank()
 * @method static self buildingSociety()
 * @method static self creditUnion()
 * @method static self mortgageManager()
 * @method static self mutualBank()
 * @method static self nonBankLender()
 *
 * @method static self isBank(int|string $value = null)
 * @method static self isBuildingSociety(int|string $value = null)
 * @method static self isCreditUnion(int|string $value = null)
 * @method static self isMortgageManager(int|string $value = null)
 * @method static self isMutualBank(int|string $value = null)
 * @method static self isNonBankLender(int|string $value = null)
 */
class BusinessChannelType extends Enum
{
    protected static function values(): array
    {
        return [
            'bank' => 'Bank',
            'building' => 'Building Society',
            'credit' => 'Credit Union',
            'mortgage' => 'Mortgage Manager',
            'mutual' => 'Mutual Bank',
            'non' => 'Non Bank Lender',
        ];
    }
}
