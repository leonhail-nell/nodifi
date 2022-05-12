<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self business()
 * @method static self investmentNonResidential()
 * @method static self investmentResidential()
 * @method static self ownerOccupied()
 * @method static self personal()
 *
 * @method static self isBusiness(int|string $value = null)
 * @method static self isInvestmentNonResidential(int|string $value = null)
 * @method static self isInvestmentResidential(int|string $value = null)
 * @method static self isOwnerOccupied(int|string $value = null)
 * @method static self isPersonal(int|string $value = null)
 */
class PrimaryPurpose extends Enum
{
    protected static function values(): array
    {
        return [
            'business' => 'Business',
            'investmentNonResidential' => 'Investment Non Residential',
            'investmentResidential' => 'Investment Residential',
            'ownerOccupied' => 'Owner Occupied',
            'personal' => 'Personal',
        ];
    }
}
