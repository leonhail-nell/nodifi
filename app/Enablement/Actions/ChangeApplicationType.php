<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\RestructureApplication\RestructureApplication;
use Illuminate\Auth\Access\AuthorizationException;

final readonly class ChangeApplicationType
{
    public function __invoke(
        Application $application,
        LoanType $loanType,
        bool $isForBusinessUse,
        ?ApplicationFormType $type,
        ?Person $primaryPerson,
        ?Person $secondaryPerson,
        ?Part $secondaryPersonRole,
    ): Application {
        throw_if(
            $loanType->isNovatedLease() || $loanType->isPropertyFinance() || $loanType->isUnknown(),
            new AuthorizationException(sprintf('Cannot change application type as loan type `%s` is unsupported.', $loanType->value)),
        );

        return match ($type?->value) {
            ApplicationFormType::Individual->value => $this->changeToIndividualApplication($application, $loanType, $isForBusinessUse, $primaryPerson, $secondaryPerson, $secondaryPersonRole),
            ApplicationFormType::Business->value => $this->changeToBusinessApplication($application, $loanType),
            ApplicationFormType::Commercial->value => $this->changeToCommercialApplication($application, $loanType),
            default => throw new \InvalidArgumentException('Unsupported application type.'),
        };
    }

    private function changeToIndividualApplication(
        Application $application,
        LoanType $loanType,
        bool $isForBusinessUse,
        ?Person $primaryPerson,
        ?Person $secondaryPerson,
        ?Part $secondaryPersonRole,
    ): Application {
        $restructure = RestructureApplication::make($application)
            ->individual()
            ->secured($loanType->isAssetFinance())
            ->commercial($isForBusinessUse)
            ->withPrimaryApplicant($primaryPerson ?: Person::create());

        if ($secondaryPersonRole?->isNonBorrowingSpouse()) {
            $restructure->withNonBorrowingSpouse($secondaryPerson ?: Person::create());
        }

        if ($secondaryPersonRole?->isApplicant()) {
            $restructure->withSecondApplicant($secondaryPerson ?: Person::create());
        }

        return $restructure->save();
    }

    private function changeToBusinessApplication(Application $application, LoanType $loanType): Application
    {
        return RestructureApplication::make($application)
            ->business()
            ->secured($loanType->isAssetFinance())
            ->save();
    }

    private function changeToCommercialApplication(Application $application, LoanType $loanType): Application
    {
        return RestructureApplication::make($application)
            ->commercial()
            ->save();
    }
}
