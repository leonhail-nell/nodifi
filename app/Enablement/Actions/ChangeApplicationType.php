<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationType;

final readonly class ChangeApplicationType
{
    public function __invoke(
        Application $application,
        ApplicantType $toType,
        bool $isForBusinessUse,
    ): Application {
        if ($this->noChangesAreRequired($application, $toType, $isForBusinessUse)) {
            return $application;
        }

        $this->updateApplication(
            $application,
            $toType,
            $isForBusinessUse
        );

        $this->updateLoan(
            $application,
            $toType,
            $isForBusinessUse
        );

        $this->deleteApplicationStructure(
            $application,
            $toType,
        );

        return $application->refresh();
    }

    private function deleteApplicationStructure(
        Application $application,
        ApplicantType $type,
    ): void {
        if ($application->applicant_type?->equals($type)) {
            return;
        }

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
        bool $isForBusinessUse,
    ): void {
        $application->loan->forceFill([
            'kind_id' => $type->isBusiness()
                ? (string) Kinds\Loan::company()
                : (string) Kinds\Loan::individual(),
            'finance_for_business_purposes' => YesNo::fromBooleanValue($type->isBusiness() || $isForBusinessUse)->value,
            'personal_loan_reason' => null,
        ])->save();
    }

    private function noChangesAreRequired(
        Application $application,
        ApplicantType $type,
        bool $isForBusinessUse,
    ): bool {
        return $application->applicant_type?->equals($type)
            && $application->isCommercial() === $isForBusinessUse;
    }
}
