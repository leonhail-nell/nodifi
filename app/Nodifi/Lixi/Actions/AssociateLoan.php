<?php

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Loan as ApplicationLoan;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Values\LoanType;

class AssociateLoan extends LixiAction
{
    public function execute(): void
    {
        if ($this->getApplication()->leads()->exists()) {
            return;
        }

        $this->getApplication()->loan()->save(ApplicationLoan::make()->forceFill([
            'kind_id' => $this->request->input('loans.kind') ?: Loan::individual()->value,
            'loan_type' => $this->request->input('loans.type') ?: LoanType::assetFinance()->value,
            'lead_purpose' => $this->request->input('loans.product'),
            'finance_for_business_purposes' => isset($this->getPackage()->application()->companyApplicant) ? 'Yes' : 'No',
        ]));
    }
}
