<?php

declare(strict_types=1);

namespace App\Enums\ReferralHubs;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Options;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ReferralHubAvailability: string
{
    use Options;

    case Closed = 'Closed';

    case Open = 'Open';
}
