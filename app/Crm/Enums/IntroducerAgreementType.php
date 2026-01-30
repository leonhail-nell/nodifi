<?php

declare(strict_types=1);

namespace App\Crm\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum IntroducerAgreementType: string
{
    use TriesFromNull;

    case None = 'None';

    case AFX = 'AFX';

    case PrivatePaid = 'Private - Paid';

    case PrivateUnpaid = 'Private - Unpaid';

    public function isIntroducer(): bool
    {
        return $this !== self::None;
    }
}
