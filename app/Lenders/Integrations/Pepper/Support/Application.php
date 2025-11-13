<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Support;

use App\Models\Application as Models;

class Application
{
    public function __construct(private Models\Application $application) {}

    public function anyForeseeableChangesImpactingLoanRepayment(): ?bool
    {
        return match (true) {
            $this->application->requiresBid() => $this->application->bid?->has_changing_circumstances,
            $this->application->requiresCpdd() => $this->application->creditProposalDisclosure?->has_changing_circumstances,
            default => null,
        };
    }

    public function requiresRetirementDisclaimer(): bool
    {
        return $this
            ->application
            ->peopleOnPartTree()
            ->filter->isApplicant()
            ->contains(fn ($person) => new Person($person)->requiresRetirementDisclaimer());
    }
}
