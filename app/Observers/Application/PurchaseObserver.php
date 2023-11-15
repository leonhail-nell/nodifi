<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application\Purchase;

class PurchaseObserver
{
    public function updated(Purchase $purchase): void
    {
        if ($purchase->isDirty()) {

            $purchase->required_loan_amount = $purchase->recalculated_required_loan_amount;

            $purchase->application?->loan?->update([
                'actual_required_loan_amount' => $purchase->application->purchases->sum('required_loan_amount'),
            ]);
        }
    }
}
