<?php

declare(strict_types=1);

namespace App\Enablement\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[Typescript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum SmsDocuments: string
{
    case PrivacyAndOrCreditGuideAndQuote = 'PrivacyAndOrCreditGuideAndQuote';

    case BrokerAcknowledgement = 'BrokerAcknowledgement';
}
