<?php

declare(strict_types=1);

namespace App\Enums\CommercialLending;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum DebtServicingMethod: string
{
    case ConsolidatedGroup = 'Consolidated Group';

    case SelectBusinesses = 'Select Businesses';
}
