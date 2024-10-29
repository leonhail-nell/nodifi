<?php

declare(strict_types=1);

namespace App\Enums\Documents;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum BrokerageAndOriginationInvoiceType: string
{
    case Brokerage = 'Brokerage';

    case Origination = 'Origination';

    case Rebate = 'Rebate';
}
