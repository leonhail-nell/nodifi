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
    ) {}

    public static function fromApplicationForBid(Application $application): self
    {
        $bid = $application->bid;

        return new self(
            customerPriorities: $bid?->customer_priorities?->toArray() ?: [],
            otherCustomerPriorities: $bid?->other_priorities ?: ''
        );
    }

    public static function fromApplicationForCpd(Application $application): self
    {
        $cpd = $application->creditProposalDisclosure;

        return new self(
            customerPriorities: $cpd?->customer_priorities?->toArray() ?: [],
            otherCustomerPriorities: $cpd?->other_priorities ?: ''
        );
    }
}
