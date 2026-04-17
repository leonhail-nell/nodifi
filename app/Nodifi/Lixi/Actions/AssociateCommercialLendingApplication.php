<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Enums\Applications\ProductType;
use App\Enums\YesNo;
use App\Features\CommercialInvestmentProduct;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Values;
use Laravel\Pennant\Feature;

class AssociateCommercialLendingApplication extends LixiAction
{
    public function execute(): void
    {
        if (Values\ApplicationType::tryFrom($this->request->input('loans.application_type'))?->isCommercialLending() !== true) {
            return;
        }

        // Product requirement that if a commercial lending application comes through for a non-sole trader individual
        // we instead align the application to support the new commercial investment (if enabled via feature flag)
        // eg. Configured as Individual for Business application
        if (Feature::active(CommercialInvestmentProduct::class) && filled($primaryApplicant = $this->getApplication()->primaryApplicant()) && ! $primaryApplicant->is_sole_trader) {
            $investmentProperty = ProductType::InvestmentCommercialProperty;

            $this->getApplication()->loan?->forceFill([
                'kind_id' => Loan::individual()->value,
                'loan_type' => $investmentProperty->toLoanType(),
                'finance_for_business_purposes' => YesNo::Yes->value,
                'product_type' => $investmentProperty,
            ])->save();

            return;
        }

        $this->getApplication()->update([
            'type' => Values\ApplicationType::commercialLending()->value,
        ]);

        $this->getApplication()->loan?->forceFill([
            'kind_id' => Loan::company()->value,
            'loan_type' => Values\LoanType::unknown()->value,
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])->save();
    }
}
