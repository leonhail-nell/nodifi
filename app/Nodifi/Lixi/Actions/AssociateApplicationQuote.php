<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Calculators\Actions\StoreCalculatorAction;
use App\Calculators\Enums\CalculatorType;
use App\Enums\Applications\ProductType;

class AssociateApplicationQuote extends LixiAction
{
    public function execute(): void
    {
        if (blank(($loanDetails = $this->getPackage()->loanDetails())->uniqueID)) {
            return;
        }

        $type = ProductType::fromLixiLoanType($loanDetails->loanType, $this->getApplication()->isCommercial());

        if (! $type->supportsStructuredPayments()) {
            return;
        }

        $calculator = app(StoreCalculatorAction::class)->__invoke(
            type: CalculatorType::AmortisationCalculator,
            application: $this->getApplication(),
            input: [
                'type' => $type->value,
                'term' => (string) $loanDetails->term?->toMonths(),
                'purchaseAmount' => (string) $loanDetails->amountRequested,
            ],
        );

        $this->getApplication()->applicationQuotes()->forceCreate([
            'name' => 'Loan Calculator',
        ])->loanCalculator()->associate($calculator)->save();
    }
}
