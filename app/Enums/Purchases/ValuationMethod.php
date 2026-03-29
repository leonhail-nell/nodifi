<?php

declare(strict_types=1);

namespace App\Enums\Purchases;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ValuationMethod: string
{
    use TriesFromNull;

    case OwnersEstimatedMarketValue = 'Owners Estimated Market Value';

    case LicensedValuation = 'Licensed Valuation';

    case DesktopValuation = 'Desktop Valuation';

    case ContractOfSale = 'Contract of Sale';
}
