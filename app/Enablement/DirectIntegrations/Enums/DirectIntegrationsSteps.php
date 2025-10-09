<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum DirectIntegrationsSteps: string
{
    case Validation = 'validation';

    case LenderSpecificData = 'lenderSpecificData';

    case LenderSubmission = 'lenderSubmission';
}
