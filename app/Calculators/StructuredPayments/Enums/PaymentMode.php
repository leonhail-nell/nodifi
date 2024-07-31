<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Enums;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
enum PaymentMode: string
{
    case Arrears = 'In Arrears';

    case Advance = 'In Advance';
}
