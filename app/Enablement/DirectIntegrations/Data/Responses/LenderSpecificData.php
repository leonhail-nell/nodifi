<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses;

use App\Data\Data;
use App\Enablement\ApplicationValidation\Data\Responses\MessageData;
use App\Enablement\DirectIntegrations\Data\Responses\PepperConsumer\PepperConsumerData;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LenderSpecificData extends Data
{
    public function __construct(
        /** @var MessageData[] $data */
        public array $validation,
        /** @var PepperConsumerData|LenderSpecificFormData|null $data */
        public $data,
    ) {}
}
