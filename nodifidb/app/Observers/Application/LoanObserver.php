<?php

namespace App\Observers\Application;

use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\LoanType;
use Illuminate\Support\Str;

class LoanObserver
{
    public function updating(Loan $loan): void
    {
        if (! $loan->isDirty('actual_lender') || is_null($loan->actual_lender)) {
            return;
        }

        // Due to these Pepper and Liberty pre-dating our current naming conventions, we need
        // to account for these specific scenarios when dealing with loans related to them.
        $loan->actual_lender_quote_algorithm_slug = LenderQuoteAlgorithm::fromLenderSlug($loan->actual_lender)
            ->reject(function (LenderQuoteAlgorithm $lqa) use ($loan) {
                return $loan->actual_lender === 'pepper'
                    && $loan->isConsumer()
                    && ! Str::contains($lqa->slug, 'consumer');
            })
            ->reject(function (LenderQuoteAlgorithm $lqa) use ($loan) {
                return $loan->actual_lender === 'liberty'
                    && $loan->isCommercial()
                    && ! Str::contains($lqa->slug, 'commercial');
            })
            ->filter(function (LenderQuoteAlgorithm $lqa) use ($loan) {
                $type = (LoanType::tryFrom($loan->loan_type)?->equals(LoanType::assetFinance()) ?: false)
                    ? 'asset'
                    : 'personal';

                return Str::contains($lqa->slug, $type);
            })
            ->first()?->slug;
    }
}
