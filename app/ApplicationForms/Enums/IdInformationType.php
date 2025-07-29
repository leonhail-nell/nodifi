<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum IdInformationType: string
{
    case DriversLicence = 'Drivers Licence';

    case Medicare = 'Medicare';

    case Passport = 'Passport';

    case ProofOfAge = 'Proof Of Age';
}
