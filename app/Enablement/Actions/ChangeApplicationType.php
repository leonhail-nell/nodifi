<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Validation\ValidationException;

final readonly class ChangeApplicationType
{
    public function __invoke(
        Application $application,
        ApplicantType $toType,
        LoanType $loanType,
        bool $isForBusinessUse,
        ?Person $primaryPerson,
        ?Person $secondaryPerson,
        ?Part $secondaryPersonRole,
    ): Application {
        if ($this->noChangesAreRequired($application, $toType, $loanType, $isForBusinessUse)) {
            return $application;
        }

        throw_if(
            is_null($primaryPerson) && filled($secondaryPerson),
            ValidationException::withMessages([
                'primaryPerson' => 'Primary applicant is required.',
            ])
        );

        throw_if(
            filled($secondaryPerson) && is_null($secondaryPersonRole),
            ValidationException::withMessages([
                'secondaryPersonRole' => 'Secondary person role is required.',
            ])
        );

        $this->updateApplication(
            $application,
            $toType,
            $isForBusinessUse
        );

        $this->updateLoan(
            $application,
            $toType,
            $loanType,
            $isForBusinessUse
        );

        $this->deleteApplicationStructure(
            $application,
            $toType,
            $loanType,
        );

        $this->setPeopleRoles(
            $toType,
            $application,
            $primaryPerson,
            $secondaryPerson,
            $secondaryPersonRole,
        );

        return $application->refresh();
    }

    private function setPeopleRoles(
        ApplicantType $type,
        Application $application,
        ?Person $primaryPerson,
        ?Person $secondaryPerson,
        ?Part $secondaryPersonRole,
    ): void {
        if ($type->isBusiness()) {
            return;
        }

        if ($primaryPerson) {
            AddApplicationPart::make($application)
                ->add($primaryPerson)
                ->toLoan()
                ->asPrimaryApplicant()->save();
        }

        if ($secondaryPerson && $secondaryPersonRole) {
            AddApplicationPart::make($application)
                ->add($secondaryPerson)
                ->toLoan()
                ->as($secondaryPersonRole)->save();
        }
    }

    private function deleteApplicationStructure(
        Application $application,
        ApplicantType $type,
        LoanType $loanType,
    ): void {
        $application->parts()->delete();
    }

    private function updateApplication(
        Application $application,
        ApplicantType $type,
        bool $isForBusinessUse,
    ): void {
        $application->forceFill([
            'type' => match (true) {
                $type->isBusiness() => ApplicationType::commercialCompany(),
                $type->isPerson() && $isForBusinessUse => ApplicationType::commercialPAYGChattelMortgage(),
                default => ApplicationType::consumerIndividual()
            },
        ])->save();
    }

    private function updateLoan(
        Application $application,
        ApplicantType $type,
        LoanType $loanType,
        bool $isForBusinessUse,
    ): void {
        $application->loan->forceFill([
            'kind_id' => $type->isBusiness()
                ? (string) Kinds\Loan::company()
                : (string) Kinds\Loan::individual(),
            'finance_for_business_purposes' => YesNo::fromBooleanValue($type->isBusiness() || $isForBusinessUse)->value,
            'personal_loan_reason' => null,
            'loan_type' => $loanType,
        ])->save();
    }

    private function noChangesAreRequired(
        Application $application,
        ApplicantType $type,
        LoanType $loanType,
        bool $isForBusinessUse,
    ): bool {
        return $application->applicant_type?->equals($type)
            && $application->isCommercial() === $isForBusinessUse && $application->loan?->loan_type === $loanType->value;
    }
}
