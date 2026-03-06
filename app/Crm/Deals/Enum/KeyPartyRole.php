<?php

declare(strict_types=1);

namespace App\Crm\Deals\Enum;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum KeyPartyRole: string
{
    case Applicant = 'Applicant';

    case Trustee = 'Trustee';

    case Guarantor = 'Guarantor';

    case KeyIndividual = 'Key Individual';

    case KeyOrganisation = 'Key Organisation';

    case Spv = 'SPV';

    public function sortPriority(): int
    {
        return match ($this) {
            self::Applicant => 1,
            self::Trustee => 2,
            self::Guarantor => 3,
            self::Spv => 4,
            self::KeyIndividual => 5,
            self::KeyOrganisation => 6,
        };
    }
}
