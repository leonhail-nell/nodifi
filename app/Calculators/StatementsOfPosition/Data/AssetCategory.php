<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Data;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum AssetCategory: string
{
    case CashInBank = 'Cash in Bank';

    case Property = 'Property';

    case InvestmentsAndSuper = 'Investments and Superannuation';

    case VehiclesAndEquipment = 'Vehicles and Equipment';

    case BusinessInvestments = 'Business Investments';

    case OtherAssets = 'Other Assets';
}
