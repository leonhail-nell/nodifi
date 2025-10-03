<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses;

use App\Data\Data;
use App\Enablement\DirectIntegrations\Enums\LenderSpecificForm;
use Spatie\TypeScriptTransformer\Attributes\LiteralTypeScriptType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
abstract class LenderSpecificFormData extends Data
{
    public function __construct(
        #[LiteralTypeScriptType('null')]
        public LenderSpecificForm $form,
    ) {}
}
