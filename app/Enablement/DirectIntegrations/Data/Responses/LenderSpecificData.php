<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses;

use App\Data\Data;
use App\Enablement\DirectIntegrations\Data\Responses\PepperConsumer\PepperConsumerData;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LenderSpecificData extends Data
{
    public function __construct(
        public array $validation,
        /** @var PepperConsumerData|Data|null $data */
        public $data,
    ) {}
}
