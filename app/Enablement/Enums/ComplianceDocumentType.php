<?php

declare(strict_types=1);

namespace App\Enablement\Enums;

use App\Models\Application\Application;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ComplianceDocumentType: string
{
    case Bid = 'BID';

    case Cpdd = 'CPDD';

    public static function fromApplication(Application $application): ?self
    {
        return match (true) {
            $application->requiresBid() => self::Bid,
            $application->requiresCpdd() => self::Cpdd,
            default => null
        };
    }
}
