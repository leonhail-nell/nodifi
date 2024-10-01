<?php

declare(strict_types=1);

namespace App\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ReferralType: string
{
    case CoPilot = 'Co-Pilot';

    case Hybrid = 'Hybrid';

    case TickFlick = 'Tick n Flick';

    public function toSubmissionType(): string
    {
        return match ($this) {
            self::CoPilot => 'Full Application',
            self::Hybrid => 'Full Application',
            self::TickFlick => 'Lead'
        };
    }
}
