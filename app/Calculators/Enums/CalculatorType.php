<?php

declare(strict_types=1);

namespace App\Calculators\Enums;

use App\Models\Application\Business;
use App\Models\Application\Person;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum CalculatorType: string
{
    case AmortisationCalculator = 'Amortisation Calculator';

    case BusinessActivityStatement = 'Business Activity Statement';

    case BusinessPlan = 'Business Plan';

    case FinancialScorecard = 'Financial Scorecard';

    case PropertyDevelopmentFundingWorksheet = 'Property Development Funding Worksheet';

    case StatementOfPosition = 'Statement Of Position';

    case TenancySchedule = 'Tenancy Schedule';

    case WeightedAverageLeaseExpiry = 'Weighted Average Lease Expiry';

    /**
     * @return array<array-key, class-string>
     */
    public function applicantTypes(): array
    {
        return match ($this) {
            self::StatementOfPosition => [Business::class, Person::class],
            self::BusinessActivityStatement => [Business::class, Person::class],
            self::PropertyDevelopmentFundingWorksheet => [Business::class, Person::class],
            self::WeightedAverageLeaseExpiry => [Business::class, Person::class],
            default => [Business::class],
        };
    }
}
