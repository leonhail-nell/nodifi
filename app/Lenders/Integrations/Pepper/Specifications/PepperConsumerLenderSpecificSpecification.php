<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications;

use App\Lenders\Integrations\Pepper\Specifications\ConsumerLenderSpecific\IncomeSpecification;
use App\Lenders\Integrations\Pepper\Specifications\ConsumerLenderSpecific\LoanSpecification;
use App\Lenders\Integrations\Pepper\Specifications\ConsumerLenderSpecific\PrimaryApplicantSpecification;
use App\Lenders\Integrations\Pepper\Specifications\ConsumerLenderSpecific\SecondaryPersonSpecification;
use App\Lenders\Integrations\Pepper\Support as Pepper;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Specification;

class PepperConsumerLenderSpecificSpecification extends Specification
{
    public function __construct(private Application $application) {}

    public function run(): array
    {
        $primaryPerson = $this->application->primaryApplicant();

        $secondaryPerson = $this->application->secondaryPerson();

        return (new LoanSpecification($this->application))
            ->if(filled($primaryPerson), function () use ($primaryPerson) {
                /** @var \App\Models\Application\Person $primaryPerson */
                return new PrimaryApplicantSpecification($primaryPerson)
                    ->and(new Pepper\Person($primaryPerson)
                        ->employments()
                        ->map(fn ($income) => new IncomeSpecification($income))
                        ->values()
                    );
            })
            ->if(filled($secondaryPerson) && $secondaryPerson->isApplicant(), function () use ($secondaryPerson) {
                /** @var \App\Models\Application\Person $secondaryPerson */
                return new SecondaryPersonSpecification($secondaryPerson)
                    ->and(new Pepper\Person($secondaryPerson)
                        ->employments()
                        ->reject->isPrevious()
                        ->map(fn ($income) => new IncomeSpecification($income))
                        ->values()
                    );
            })
            ->run();
    }
}
