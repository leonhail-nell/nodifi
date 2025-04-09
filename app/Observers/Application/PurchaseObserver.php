<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application\Purchase;

class PurchaseObserver
{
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
    }

    public function deleted(Purchase $purchase): void
    {
        if ($purchase->application?->loan?->isUnsecured()) {
            return;
        }

        $purchase->application?->load('purchasesAndPolicies')->loan?->update([
            'actual_required_loan_amount' => $purchase->application?->purchasesAndPolicies->filter->is_financed->sum('required_loan_amount'),
        ]);
    }
}
