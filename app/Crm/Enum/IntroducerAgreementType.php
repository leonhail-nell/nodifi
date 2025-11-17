<?php

declare(strict_types=1);

namespace App\Crm\Enum;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum IntroducerAgreementType: string
{
    case None = 'None';

    case LMG = 'LMG';

    case PrivatePaid = 'Private - Paid';

    case PrivateUnpaid = 'Private - Unpaid';
}
