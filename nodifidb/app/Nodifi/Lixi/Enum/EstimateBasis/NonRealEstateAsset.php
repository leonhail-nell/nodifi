<?php

namespace App\Nodifi\Lixi\Enum\EstimateBasis;

use Spatie\Enum\Enum;

/**
 * @method static self applicantEstimate()
 * @method static self certifiedValuation()
 * @method static self contractofSale()
 * @method static self priceGuide()
 *
 * @method static self isApplicantEstimate(int|string $value = null)
 * @method static self isCertifiedValuation(int|string $value = null)
 * @method static self isContractofSale(int|string $value = null)
 * @method static self isPriceGuide(int|string $value = null)
 */
class NonRealEstateAsset extends Enum
{
    protected static function values(): array
    {
        return [
            'applicantEstimate' => 'Applicant Estimate',
            'certifiedValuation' => 'Certified Valuation',
            'contractofSale' => 'Contract of Sale',
            'priceGuide' => 'Price Guide',
        ];
    }
}
