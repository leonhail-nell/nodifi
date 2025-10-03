<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses\PepperConsumer;

use App\Enablement\DirectIntegrations\Data\Responses\LenderSpecificFormData;
use App\Enablement\DirectIntegrations\Enums\LenderSpecificForm;
use App\Models\Application\Application;
use Spatie\TypeScriptTransformer\Attributes\LiteralTypeScriptType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PepperConsumerData extends LenderSpecificFormData
{
    public function __construct(
        #[LiteralTypeScriptType('"'.LenderSpecificForm::PepperConsumer->value.'"')]
        public LenderSpecificForm $form = LenderSpecificForm::PepperConsumer,
        public string $example = 'example',
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self();
    }
}
