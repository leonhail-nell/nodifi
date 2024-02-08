<?php

declare(strict_types=1);

namespace App\Enums\CommercialLending;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ConductRating: string
{
    case VeryPoor = 'Very Poor';

    case Poor = 'Poor';

    case Average = 'Average';

    case Good = 'Good';

    case Excellent = 'Excellent';
}
