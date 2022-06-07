<?php

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Enum\Kinds\Loan;
class AssociateLoan extends LixiAction
{
    public function execute(): void
    {
        $this->getApplication()->loan()->create([
            'loan_type' => $this->request->input('loans.type'),
            'lead_purpose' => $this->request->input('loans.product'),
            'kind_id' => $this->request->input('loans.kind') ?: Loan::individual()->value,
            'finance_for_business_purposes' => isset($this->getPackage()->application()->companyApplicant) ? 'Yes' : 'No',
        ]);
    }
}
