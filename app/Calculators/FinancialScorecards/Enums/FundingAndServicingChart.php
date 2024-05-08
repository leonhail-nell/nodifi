<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum FundingAndServicingChart: string
{
    case DebtToAssets = 'debt-to-assets';

    case DebtToEquity = 'debt-to-equity';

    case DebtToEbitdao = 'debt-to-ebitdao';

    case InterestCover = 'interest-cover';
}
