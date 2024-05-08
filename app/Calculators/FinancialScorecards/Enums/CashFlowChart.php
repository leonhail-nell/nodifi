<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum CashFlowChart: string
{
    case ReceivableDays = 'receivable-days';

    case InventoryDays = 'inventory-days';

    case PayablesDays = 'payables-days';

    case WorkingCapitalDays = 'working-capital-days';
}
