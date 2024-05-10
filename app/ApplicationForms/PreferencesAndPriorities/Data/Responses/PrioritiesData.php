<?php

declare(strict_types=1);

namespace App\ApplicationForms\PreferencesAndPriorities\Data\Responses;

use App\Data\Data;
use App\Models\Application\Application;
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

    public static function fromApplication(Application $application): self
    {
        $bid = $application->bid;

        return new static(
            customerPriorities: $bid?->customer_priorities?->toArray() ?: [],
            otherCustomerPriorities: $bid?->other_priorities ?: ''
        );
    }
}
