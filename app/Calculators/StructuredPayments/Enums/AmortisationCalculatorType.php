<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Enums;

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
}
