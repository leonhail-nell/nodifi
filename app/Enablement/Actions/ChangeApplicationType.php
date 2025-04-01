<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enablement\Data\UpdateLoanDetailsData;
use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\RestructureApplication\RestructureApplication;

final readonly class ChangeApplicationType
{
    public function __construct(private UpdateLoanDetails $updateLoanDetails) {}

    public function __invoke(
        Application $application,
        bool $isForBusinessUse,
        ?ApplicationFormType $type,
        ?Person $primaryPerson,
        ?Person $secondaryPerson,
        ?Part $secondaryPersonRole,
    ): Application {
        return match ($type?->value) {
            ApplicationFormType::Individual->value => $this->changeToIndividualApplication($application, $isForBusinessUse, $primaryPerson, $secondaryPerson, $secondaryPersonRole),
            ApplicationFormType::Business->value => $this->changeToBusinessApplication($application),
            ApplicationFormType::Commercial->value => $this->changeToCommercialApplication($application),
            default => throw new \InvalidArgumentException('Unsupported application type.'),
        };
    }

    private function changeToIndividualApplication(
        Application $application,
        bool $isForBusinessUse,
        ?Person $primaryPerson,
        ?Person $secondaryPerson,
        ?Part $secondaryPersonRole,
    ): Application {
        $restructure = RestructureApplication::make($application)
            ->individual()
            ->commercial($isForBusinessUse)
            ->withPrimaryApplicant($primaryPerson ?: Person::create());

        if ($secondaryPersonRole?->isNonBorrowingSpouse()) {
            $restructure->withNonBorrowingSpouse($secondaryPerson ?: Person::create());
        }

        if ($secondaryPersonRole?->isApplicant()) {
            $restructure->withSecondApplicant($secondaryPerson ?: Person::create());
        }

        return $this->updateLoanDetails($restructure->save());
    }

    private function changeToBusinessApplication(Application $application): Application
    {
        return $this->updateLoanDetails(RestructureApplication::make($application)
            ->business()
            ->save()
        );
    }

    private function changeToCommercialApplication(Application $application): Application
    {
        return RestructureApplication::make($application)
            ->commercial()
            ->save();
    }

    private function updateLoanDetails(Application $application): Application
    {
        $this->updateLoanDetails->__invoke($application, UpdateLoanDetailsData::fromApplication($application));

        return $application->refresh();
    }
}
