<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self business()
 * @method static self investmentNonResidential()
 * @method static self investmentResidential()
 * @method static self ownerOccupied()
 * @method static self personal()
 *
 * @method static bool isBusiness(int|string $value = null)
 * @method static bool isInvestmentNonResidential(int|string $value = null)
 * @method static bool isInvestmentResidential(int|string $value = null)
 * @method static bool isOwnerOccupied(int|string $value = null)
 * @method static bool isPersonal(int|string $value = null)
 */
class PrimaryPurposeLoanPurpose extends Enum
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
