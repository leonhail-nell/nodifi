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
    case BusinessActivityStatement = 'Business Activity Statement';

    case FinancialScorecard = 'Financial Scorecard';

    case StatementOfPosition = 'Statement Of Position';

    case BusinessPlan = 'Business Plan';

    case PropertyDevelopmentFundingWorksheet = 'Property Development Funding Worksheet';

    case WeightedAverageLeaseExpiry = 'Weighted Average Lease Expiry';

    case TenancySchedule = 'Tenancy Schedule';

    /**
     * @return array<array-key, class-string>
     */
    public function applicantTypes(): array
    {
        return match ($this) {
            self::StatementOfPosition => [Business::class, Person::class],
            default => [Business::class],
        };
    }
}
