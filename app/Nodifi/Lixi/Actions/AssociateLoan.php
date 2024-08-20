<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Loan as ApplicationLoan;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Values\LoanType;

class AssociateLoan extends LixiAction
{
    public function execute(): void
    {
        $isCompanyApplicant = isset($this->getPackage()->application()->companyApplicant);

        $loanType = ReferralHubLoanType::tryFromName($this->request->input('loans.loanType') ?: '');

        $this->getApplication()->loan()->save(ApplicationLoan::make()->forceFill([
            'kind_id' => $this->request->input('loans.kind') ?: ($isCompanyApplicant ? Loan::company() : Loan::individual())->value,
            'loan_type' => $this->getLoanType($loanType)->value,
            'lead_purpose' => $this->request->input('loans.product'),
            'finance_for_business_purposes' => $this->isFinanceForBusinessPurposes($isCompanyApplicant, $loanType) ? 'Yes' : 'No',
        ]));
    }

    protected function isFinanceForBusinessPurposes(bool $isCompanyApplicant, ?ReferralHubLoanType $loanType): bool
    {
        if ($isCompanyApplicant) {
            return true;
        }

        if ($this->getReferralHub()?->trigger_assister_submission
            && $this->request->filled('referralTypeId')
        ) {
            return true;
        }

        return $loanType?->isFinanceForBusiness() ?: false;
    }

    protected function getLoanType(?ReferralHubLoanType $loanType): LoanType
    {
        return match (true) {
            filled($loanType?->toLoanType()) => $loanType->toLoanType(),
            $this->request->filled('loans.type') => LoanType::from($this->request->input('loans.type')),
            default => LoanType::assetFinance(),
        };
    }
}
