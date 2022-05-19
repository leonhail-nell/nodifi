<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self applicantEstimate()
 * @method static self certifiedValuation()
 * @method static self contractOfSale()
 * @method static self priceGuide()
 *
 * @method static bool isApplicantEstimate(int|string $value = null)
 * @method static bool isCertifiedValuation(int|string $value = null)
 * @method static bool isContractOfSale(int|string $value = null)
 * @method static bool isPriceGuide(int|string $value = null)
 */
class EstimateBasisNonRealEstateAsset extends Enum
{
    protected static function values(): array
    {
        return [
            'applicantEstimate' => 'Applicant Estimate',
            'certifiedValuation' => 'Certified Valuation',
            'contractOfSale' => 'Contract of Sale',
            'priceGuide' => 'Price Guide',
        ];
    }
}
