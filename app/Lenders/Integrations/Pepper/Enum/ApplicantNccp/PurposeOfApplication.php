<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\ApplicantNccp;

use Spatie\Enum\Enum;

/**
 * @method static self purchaseTheAsset()
 * @method static self purchaseTheAssetPlusFinanceInsurances()
 * @method static self refinanceLoanOnTheAsset()
 * @method static self refinanceLoanOnTheAssetPlusFinanceInsurances()
 * @method static bool isPurchaseTheAsset(int|string $value = null)
 * @method static bool isPurchaseTheAssetPlusFinanceInsurances(int|string $value = null)
 * @method static bool isRefinanceLoanOnTheAsset(int|string $value = null)
 * @method static bool isRefinanceLoanOnTheAssetPlusFinanceInsurances(int|string $value = null)
 */
class PurposeOfApplication extends Enum
{
    protected static function values(): array
    {
        return [
            'purchaseTheAsset' => 'Purchase the asset',
            'purchaseTheAssetPlusFinanceInsurances' => 'Purchase the asset plus finance insurances',
            'refinanceLoanOnTheAsset' => 'Refinance loan on the asset',
            'refinanceLoanOnTheAssetPlusFinanceInsurances' => 'Refinance loan on the asset plus finance insurances',
        ];
    }
}
