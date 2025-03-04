<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum TrustType: string
{
    use TriesFromNull;

    case DiscretionaryTrust = 'Discretionary Trust';

    case UnitTrust = 'Unit Trust';

    case TrustOther = 'Trust - Other';
}
