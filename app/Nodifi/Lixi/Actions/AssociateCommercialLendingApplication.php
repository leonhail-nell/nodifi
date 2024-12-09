<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Enums\YesNo;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;

class AssociateCommercialLendingApplication extends LixiAction
{
    public function execute(): void
    {
        if (Values\ApplicationType::tryFrom($this->request->input('loans.application_type'))?->isCommercialLending() !== true) {
            return;
        }

        $this->getApplication()->update([
            'type' => Values\ApplicationType::commercialLending()->value,
        ]);

        $this->getApplication()->loan?->update([
            'kind_id' => Kinds\Loan::company()->value,
            'loan_type' => Values\LoanType::unknown()->value,
            'finance_for_business_purposes' => YesNo::Yes->value,
        ]);
    }
}
