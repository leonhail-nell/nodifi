<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Loan as ApplicationLoan;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Values\LoanType;

class AssociateLoan extends LixiAction
{
    public function execute(): void
    {
        $isCompanyApplicant = isset($this->getPackage()->application()->companyApplicant);

        $this->getApplication()->loan()->save(ApplicationLoan::make()->forceFill([
            'kind_id' => $this->request->input('loans.kind') ?: ($isCompanyApplicant ? Loan::company() : Loan::individual())->value,
            'loan_type' => $this->request->input('loans.type') ?: LoanType::assetFinance()->value,
            'lead_purpose' => $this->request->input('loans.product'),
            'finance_for_business_purposes' => $this->isFinanceForBusinessPurposes($isCompanyApplicant) ? 'Yes' : 'No',
        ]));
    }

    protected function isFinanceForBusinessPurposes(bool $isCompanyApplicant): bool
    {
        if ($isCompanyApplicant) {
            return true;
        }

        if ($this->getReferralHub()?->trigger_assister_submission
            && $this->request->filled('referralTypeId')
        ) {
            return true;
        }

        return false;
    }
}
