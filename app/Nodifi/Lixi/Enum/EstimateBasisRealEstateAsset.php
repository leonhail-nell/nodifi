<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self applicantEstimate()
 * @method static self bankAssessment()
 * @method static self certifiedValuation()
 * @method static self contractOfSale()
 * @method static self electronicValuation()
 * @method static self RPData()
 * @method static self ratesNotice()
 * @method static bool isApplicantEstimate(int|string $value = null)
 * @method static bool isBankAssessment(int|string $value = null)
 * @method static bool isCertifiedValuation(int|string $value = null)
 * @method static bool isContractOfSale(int|string $value = null)
 * @method static bool isElectronicValuation(int|string $value = null)
 * @method static bool isRPData(int|string $value = null)
 * @method static bool isRatesNotice(int|string $value = null)
 */
class EstimateBasisRealEstateAsset extends Enum
{
    protected static function values(): array
    {
        return [
            'applicantEstimate' => 'Applicant Estimate',
            'bankAssessment' => 'Bank Assessment',
            'certifiedValuation' => 'Certified Valuation',
            'contractOfSale' => 'Contract of Sale',
            'electronicValuation' => 'Electronic Valuation',
            'RPData' => 'RP Data',
            'ratesNotice' => 'Rates Notice',
        ];
    }
}
