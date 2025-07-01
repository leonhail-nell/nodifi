<?php

declare(strict_types=1);

namespace App\Enums\Applications;

use App\Models\Application\Application;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ListProduct: string
{
    case ChattelMortgageSSA = 'Chattel Mortgage / SSA';

    case Commercial = 'Commercial';

    case ConsumerLoan = 'Consumer Asset Finance';

    case PersonalLoan = 'Consumer Personal Loan';

    case LeaseNovatedLease = 'Lease / Novated Lease';

    case RentalOperatingLease = 'Rental Operating Lease';

    case InsurancePremiumFunding = 'Insurance Premium Funding';

    case CashflowBusinessFunding = 'Cashflow / Business Funding';

    public static function fromApplication(Application $application): ?self
    {
        if ($application->type?->isCommercialLending()) {
            return self::Commercial;
        }

        $productType = $application->loan?->product_type
            ?: ProductType::defaultForApplication($application);

        return match ($productType) {
            ProductType::ChattelMortgageSSA => self::ChattelMortgageSSA,
            ProductType::ConsumerLoan => self::ConsumerLoan,
            ProductType::PersonalLoan => self::PersonalLoan,
            ProductType::LeaseNovatedLease => self::LeaseNovatedLease,
            ProductType::RentalOperatingLease => self::RentalOperatingLease,
            ProductType::InsurancePremiumFunding => self::InsurancePremiumFunding,
            ProductType::BusinessFunding => self::CashflowBusinessFunding,
            default => null,
        };
    }

    public function toProductType(): ?ProductType
    {
        return match ($this) {
            self::ChattelMortgageSSA => ProductType::ChattelMortgageSSA,
            self::ConsumerLoan => ProductType::ConsumerLoan,
            self::PersonalLoan => ProductType::PersonalLoan,
            self::LeaseNovatedLease => ProductType::LeaseNovatedLease,
            self::RentalOperatingLease => ProductType::RentalOperatingLease,
            self::InsurancePremiumFunding => ProductType::InsurancePremiumFunding,
            self::CashflowBusinessFunding => ProductType::BusinessFunding,
            default => null,
        };
    }
}
