<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Enums;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
enum PrincipalInterest: string
{
    case PrincipalAndInterest = 'Principal and Interest';

    case InterestOnly = 'Interest Only';
}
