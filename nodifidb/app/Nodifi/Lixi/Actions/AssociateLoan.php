<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\LoanType;

class AssociateLoan extends LixiAction
{
    public function execute(): void
    {
        $this->getApplication()->loan()->save(Resources::getModel('loans')->forceFill([
            'kind_id' => $this->request->input('loans.kind') ?: Loan::individual()->value,
            'loan_type' => $this->request->input('loans.type') ?: LoanType::assetFinance()->value,
            'lead_purpose' => $this->request->input('loans.product') ?: LoanProduct::consumerAsset()->value,
            'finance_for_business_purposes' => isset($this->getPackage()->application()->companyApplicant) ? 'Yes' : 'No',
        ]));
    }
}
