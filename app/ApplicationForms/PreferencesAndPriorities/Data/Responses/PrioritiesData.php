<?php

declare(strict_types=1);

namespace App\ApplicationForms\PreferencesAndPriorities\Data\Responses;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PrioritiesData extends Data
{
    public function __construct(
        /** @var array<\App\Enums\ConsumerAsset\CustomerPriority> */
        public array $customerPriorities,
        public string $otherCustomerPriorities,
    ) {
    }
}
