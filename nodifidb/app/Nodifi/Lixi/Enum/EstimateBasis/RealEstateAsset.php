<?php

namespace App\Nodifi\Lixi\Enum\EstimateBasis;

use Spatie\Enum\Enum;

/**
 * @method static self applicantEstimate()
 * @method static self bankAssessment()
 * @method static self certifiedValuation()
 * @method static self contractofSale()
 * @method static self electronicValuation()
 * @method static self ratesNotice()
 * @method static self rPDat()
 *
 * @method static self isApplicantEstimate(int|string $value = null)
 * @method static self isBankAssessment(int|string $value = null)
 * @method static self isCertifiedValuation(int|string $value = null)
 * @method static self isContractofSale(int|string $value = null)
 * @method static self isElectronicValuation(int|string $value = null)
 * @method static self isRatesNotice(int|string $value = null)
 * @method static self isRPData(int|string $value = null)
 */
class RealEstateAsset extends Enum
{
    protected static function values(): array
    {
        return [
            'applicantEstimate' => 'Applicant Estimate',
            'bankAssessment' => 'Bank Assessment',
            'certifiedValuation' => 'Certified Valuation',
            'contractofSale' => 'Contract of Sale',
            'electronicValuation' => 'Electronic Valuation',
            'ratesNotice' => 'Rates Notice',
            'rPData' => 'RP Data',
        ];
    }
}
