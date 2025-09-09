<?php

namespace App\SupportingDocuments\RequiredDocument\ProofOfIncome;

use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\SupportingDocuments\RequiredDocument\ProofOfIncome;

class IndividualTaxReturn extends ProofOfIncome
{
    public function isRequired(): bool
    {
        if (! $this->owner->application?->loan?->isConsumer()) {
            return false;
        }

        return $this->owner->incomes->whereIn('employment_job_status', [
            EmploymentJobStatus::selfEmployedSoleTrader(),
            EmploymentJobStatus::selfEmployedCompany(),
            EmploymentJobStatus::selfEmployedOther(),
        ])->isNotEmpty();
    }

    public function key(): string
    {
        return 'proof_of_income.individualTaxReturn';
    }
}
