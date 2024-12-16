<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Enums;

use App\Nodifi\Enum\Values\LoanType;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum AmortisationCalculatorType: string
{
    case ChattelMortgageSSA = 'chattel-mortgage-ssa';

    case ConsumerLoan = 'consumer-loan';

    case PersonalLoan = 'personal-loan';

    case LeaseNovatedLease = 'lease-novated-lease';

    case RentalOperatingLease = 'rental-operating-lease';

    case InsurancePremiumFunding = 'insurance-premium-funding';

    public function toLabel(): string
    {
        return match ($this) {
            self::ChattelMortgageSSA => 'Chattel Mortgage / SSA',
            self::ConsumerLoan => 'Consumer Loan',
            self::PersonalLoan => 'Personal Loan',
            self::LeaseNovatedLease => 'Lease / Novated Lease',
            self::RentalOperatingLease => 'Rental / Operating Lease',
            self::InsurancePremiumFunding => 'Insurance Premium Funding',
        };
    }

    public function toLoanType(): LoanType
    {
        return match ($this) {
            self::ChattelMortgageSSA,
            self::ConsumerLoan,
            self::RentalOperatingLease => LoanType::assetFinance(),
            self::PersonalLoan,
            self::InsurancePremiumFunding => LoanType::unsecured(),
            self::LeaseNovatedLease => LoanType::novatedLease(),
        };
    }
}
