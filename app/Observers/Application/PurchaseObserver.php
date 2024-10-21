<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application\Purchase;

class PurchaseObserver
{
    public function saving(Purchase $purchase): void
    {
        $purchase->required_loan_amount = $purchase->recalculated_required_loan_amount;
    }

    public function saved(Purchase $purchase): void
    {
        if ($purchase->application?->loan?->isUnsecured()) {
            return;
        }

        $purchase->application?->loan?->update([
            'actual_required_loan_amount' => $purchase->application?->purchases()->sum('required_loan_amount'),
        ]);
    }

    public function deleted(Purchase $purchase): void
    {
        if ($purchase->application?->loan?->isUnsecured()) {
            return;
        }

        $purchase->application?->loan?->update([
            'actual_required_loan_amount' => $purchase->application?->purchases()->sum('required_loan_amount'),
        ]);
    }
}
