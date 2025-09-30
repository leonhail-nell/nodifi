<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses\PepperConsumer;

use App\Data\Data;
use App\Enablement\DirectIntegrations\Enums\LenderSpecificForm;
use App\Models\Application\Application;
use Spatie\TypeScriptTransformer\Attributes\LiteralTypeScriptType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PepperConsumerData extends Data
{
    public function __construct(
        #[LiteralTypeScriptType('"'.LenderSpecificForm::PepperConsumer->value.'"')]
        public LenderSpecificForm $form = LenderSpecificForm::PepperConsumer,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self();
    }
}
