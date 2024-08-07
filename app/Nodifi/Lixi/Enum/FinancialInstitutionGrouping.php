<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self allFinancialInstitutions()
 * @method static self otherFinancialInstitutions()
 * @method static self thisFinancialInstitution()
 * @method static bool isAllFinancialInstitutions(int|string $value = null)
 * @method static bool isOtherFinancialInstitutions(int|string $value = null)
 * @method static bool isThisFinancialInstitution(int|string $value = null)
 */
class FinancialInstitutionGrouping extends Enum
{
    protected static function values(): array
    {
        return [
            'allFinancialInstitutions' => 'All Financial Institutions',
            'otherFinancialInstitutions' => 'Other Financial Institutions',
            'thisFinancialInstitution' => 'This Financial Institution',
        ];
    }
}
