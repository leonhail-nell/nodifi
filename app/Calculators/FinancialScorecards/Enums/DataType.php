<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum DataType: string
{
    case Draft = 'Draft';

    case Lodged = 'Lodged';

    case Finalised = 'Finalised';

    case Interim = 'Interim';

    case Projected = 'Projected';

    case Annualised = 'Annualised';
}
