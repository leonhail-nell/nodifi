<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\ApplicantNccp;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\SaleType;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\Enum\Enum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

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
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class PurposeOfApplication extends Enum
{
    public static function fromApplication(Application $application): self
    {
        $hasPolicies = $application->policies->contains->is_financed;

        $isRefinance = SaleType::tryFromNull($application->loan?->sale_type)?->isRefinance();

        return match (true) {
            $isRefinance && $hasPolicies => self::refinanceLoanOnTheAssetPlusFinanceInsurances(),
            $isRefinance => self::refinanceLoanOnTheAsset(),
            $hasPolicies => self::purchaseTheAssetPlusFinanceInsurances(),
            default => self::purchaseTheAsset(),
        };
    }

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
