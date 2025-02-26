<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enablement\Data\Responses\PayoutData;
use App\Models\Application\Loan;

class UpdatePayoutDetails
{
    public function __invoke(
        Loan $loan,
        PayoutData $payout,
    ): Loan {
        $loan->forceFill([
            'payout_quote' => $payout->payoutQuote?->toDecimal(),
            'payout_expiry' => $payout->payoutExpiry,
            'actual_payout_amount' => $payout->actualPayoutAmount?->toDecimal(),
        ])->save();

        $loan->application?->update([
            'actual_early_payout_date' => $payout->actualPayoutDate,
        ]);

        return $loan;
    }
}
