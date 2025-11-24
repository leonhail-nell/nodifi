<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Enums;

use App\Models\Application\Kind;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum CommercialEntityType: string
{
    case SoleTrader = 'Sole Trader';

    case Company = 'Company';

    case Trustee = 'Trustee';

    case Partnership = 'Partnership';

    case Individual = 'Individual';

    public static function fromKind(Kind $kind): self
    {
        return match ($kind->id) {
            BusinessKind::company()->value => self::Company,
            BusinessKind::partnership()->value => self::Partnership,
            BusinessKind::trust()->value => self::Trustee,
            default => self::Individual,
        };
    }
}
