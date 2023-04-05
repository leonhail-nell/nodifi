<?php

namespace App\SupportingDocuments\Requirements;

use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\SupportingDocuments\Requirement;
use Illuminate\Support\Collection;

class ProofOfIncome extends Requirement
{
    public function requirements(): Collection
    {
        return collect()
            ->when(
                $this->requiresPaygProof(),
                fn (Collection $requirements) => $requirements->merge($this->require('payg'))
            )
            ->when(
                $this->requiresRentalIncomeProof(),
                fn (Collection $requirements) => $requirements->merge($this->require('rental'))
            )
            ->when(
                $this->requiresCompanyTaxReturn(),
                fn (Collection $requirements) => $requirements->merge($this->require('companyTaxReturn'))
            )
            ->when(
                $this->requiresIndividualTaxReturn(),
                fn (Collection $requirements) => $requirements->merge($this->require('individualTaxReturn'))
            )
            ->when(
                $this->requiresNoticeOfAssessment(),
                fn (Collection $requirements) => $requirements->merge($this->require('noticeOfAssessment'))
            )
            ->when(
                $this->requiresCertifiedTrustDeed(),
                fn (Collection $requirements) => $requirements->merge($this->require('certifiedTrustDeed'))
            )
            ->when(
                $this->requiresPartnerPayslip(),
                fn (Collection $requirements) => $requirements->merge($this->require('partnerPayslip'))
            );
    }

    protected function requiresPaygProof(): bool
    {
        if (! $this->person->isBorrower()) {
            return false;
        }

        return $this->person->incomes->contains('kind_id', IncomeKind::PAYGEmployment()->value);
    }

    protected function requiresRentalIncomeProof(): bool
    {
        return $this->person->incomes->contains('kind_id', IncomeKind::rentalIncome()->value);
    }

    protected function requiresCompanyTaxReturn(): bool
    {
        if (! $this->person->application->loan->isConsumer()) {
            return false;
        }

        if (! Loan::tryFrom($this->person->application->loan->kind_id)?->equals(Loan::company())) {
            return false;
        }

        return $this->person->incomes->contains(
            'employment_job_status',
            EmploymentJobStatus::selfEmployedCompany()->value
        );
    }

    protected function requiresIndividualTaxReturn(): bool
    {
        if (! $this->person->application->loan->isConsumer()) {
            return false;
        }

        if (! Loan::tryFrom($this->person->application->loan->kind_id)?->equals(Loan::company())) {
            return false;
        }

        return $this->person->incomes->contains(
            'employment_job_status',
            EmploymentJobStatus::selfEmployedSoleTrader()
        );
    }

    protected function requiresNoticeOfAssessment(): bool
    {
        return $this->requiresIndividualTaxReturn();
    }

    protected function requiresCertifiedTrustDeed(): bool
    {
        if (! $this->person->is($this->primaryPerson)) {
            return false;
        }

        return in_array($this->person->application->calculation?->application_type, [
            ApplicationType::commercialTrustIndividualTrustee(),
            ApplicationType::commercialTrustCompanyTrustee(),
        ]);
    }

    protected function requiresPartnerPayslip(): bool
    {
        return $this->person->isNonBorrower();
    }
}
