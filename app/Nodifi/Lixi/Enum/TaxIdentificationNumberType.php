<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self employerIdentificationNumber()
 * @method static self individualTaxpayerIdentificationNumber()
 * @method static self socialSecurityNumber()
 * @method static bool isEmployerIdentificationNumber(int|string $value = null)
 * @method static bool isIndividualTaxpayerIdentificationNumber(int|string $value = null)
 * @method static bool isSocialSecurityNumber(int|string $value = null)
 */
class TaxIdentificationNumberType extends Enum
{
    protected static function values(): array
    {
        return [
            'employerIdentificationNumber' => 'Employer Identification Number',
            'individualTaxpayerIdentificationNumber' => 'Individual Taxpayer Identification Number',
            'socialSecurityNumber' => 'Social Security Number',
        ];
    }
}
