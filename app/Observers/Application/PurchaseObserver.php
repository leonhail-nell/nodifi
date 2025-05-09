<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Enablement\Actions\UpdateLoanDetails;
use App\Enablement\Data\UpdateLoanDetailsData;
use App\Models\Application\Application;
use App\Models\Application\Purchase;

class PurchaseObserver
{
    public function __construct(
        private readonly UpdateLoanDetails $updateLoanDetails,
        private readonly CalculateStructuredPayments $calculateStructuredPayments,
    ) {}

    public function saving(Purchase $purchase): void
    {
        $purchase->required_loan_amount = $purchase->isAsset()
            ? $purchase->recalculated_required_loan_amount
            : $purchase->purchase_price;
    }

    public function saved(Purchase $purchase): void
    {
        if ($purchase->application?->loan?->isUnsecured()) {
            return;
        }

        $purchase->application?->load('purchasesAndPolicies')->loan?->update([
            'actual_required_loan_amount' => $purchase->application?->purchasesAndPolicies->filter->is_financed->sum('required_loan_amount'),
        ]);

        $this->updateDependentLoanFields($purchase->application);
    }

    public function deleted(Purchase $purchase): void
    {
        if ($purchase->application?->loan?->isUnsecured()) {
            return;
        }

        $purchase->application?->load('purchasesAndPolicies')->loan?->update([
            'actual_required_loan_amount' => $purchase->application?->purchasesAndPolicies->filter->is_financed->sum('required_loan_amount'),
        ]);

        $this->updateDependentLoanFields($purchase->application);
    }

    private function updateDependentLoanFields(?Application $application): void
    {
        if (is_null($application?->loan?->product_type)) {
            return;
        }

        $this->updateLoanDetails->__invoke($application, UpdateLoanDetailsData::fromApplicationWithAmortisation($application, $this->calculateStructuredPayments));
    }
}
