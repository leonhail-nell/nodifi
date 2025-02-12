<?php

declare(strict_types=1);

namespace App\Enums\CommercialLending;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum RepaymentType: string
{
    use TriesFromNull;

    case InterestOnly = 'Interest Only';

    case PrincipalAndInterest = 'Principal And Interest';
}
