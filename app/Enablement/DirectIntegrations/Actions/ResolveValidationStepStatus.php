<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Actions;

use App\Enablement\DirectIntegrations\Enums\DirectIntegrationStepStatus;
use App\Enablement\DirectIntegrations\Support\SupportedDirectIntegration;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Support\Specifications\Services\Specification;

class ResolveValidationStepStatus
{
    public function __construct(
        private readonly Specification $specification,
        private readonly SupportedDirectIntegration $supportedDirectIntegration,
    ) {}

    public function __invoke(
        Application $application,
    ): DirectIntegrationStepStatus {
        $spec = $this->supportedDirectIntegration->specification($application);

        if (is_null($spec)) {
            return DirectIntegrationStepStatus::Valid;
        }

        $nonCompliantIndividuals = $application
            ->peopleOnPartTree()
            ->filter(fn ($person) => $this->isNonCompliant($person));

        return count($this->specification->run($spec)->failures()) === 0 && $nonCompliantIndividuals->isEmpty()
        ? DirectIntegrationStepStatus::Valid
        : DirectIntegrationStepStatus::Invalid;
    }

    private function isNonCompliant(Person $person): bool
    {
        if (! $person->application) {
            return true;
        }

        if ($person->application->requiresBid() && ! $person->application->bid_status?->isSigned()) {
            return true;
        }

        if ($person->application->isConsumer() && $person->isApplicant() && ! $person->credit_guide_and_quote_status?->isSigned()) {
            return true;
        }

        return ! $person->privacy_disclosure_status->isSigned();
    }
}
