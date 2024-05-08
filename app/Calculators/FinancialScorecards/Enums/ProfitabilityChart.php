<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ProfitabilityChart: string
{
    case RevenueGrowthPercentage = 'revenue-growth-percentage';

    case GrossProfitMarginPercentage = 'gross-profit-margin-percentage';

    case NetProfitMarginPercentage = 'net-profit-margin-percentage';

    case Ebitdao = 'ebitdao';

    case ReturnOnTotalAssetsPercentage = 'return-on-total-assets-percentage';

    case ReturnOnTotalEquity = 'return-on-total-equity';
}
