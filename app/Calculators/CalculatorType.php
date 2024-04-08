<?php

declare(strict_types=1);

namespace App\Calculators;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum CalculatorType: string
{
    case BusinessActivityStatement = 'Business Activity Statement';

    case FinancialScoreCard = 'Financial Score Card';

    case StatementOfPosition = 'Statement Of Position';

    case PropertyDevelopmentFundingWorksheet = 'Property Development Funding Worksheet';
}
