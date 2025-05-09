<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Actions;

use App\ApplicationForms\Data\Models\UpdateLoanData;
use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Enablement\Actions\UpdateLoanDetails;
use App\Enablement\Data\UpdateLoanDetailsData;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Lender;
use RuntimeException;

class SaveLoanDetails
{
    public function __construct(
        private CalculateStructuredPayments $calculate,
        private UpdateLoanDetails $updateLoanDetails,
    ) {}

    public function __invoke(
        ApplicationQuote $applicationQuote,
        ?Lender $lender,
        ?string $otherLenderName,
    ) {
        $application = $applicationQuote->application;
        $loan = $application?->loan;

        throw_if(
            is_null($application) || is_null($loan),
            new RuntimeException(sprintf('Failed to update loan details for application quote `%s`', $applicationQuote->id)),
        );

        if (filled($applicationQuote->lenderComparison) && $lender) {
            $loan->forceFill([
                'actual_lender_id' => $lender->id,
                'other_lender_name' => $otherLenderName ?: '',
                ...UpdateLoanData::fromQuoteSettingActuals(
                    quoteSetting: $applicationQuote->lenderComparison,
                    lender: $lender
                )->toArray(),
            ])->save();
        }

        if (filled($applicationQuote->loanCalculator)) {
            $this->updateLoanDetails->__invoke(
                application: $application,
                data: UpdateLoanDetailsData::fromApplication($application)->mergeWithLoanCalculator(
                    $applicationQuote->loanCalculator,
                    $this->calculate,
                ),
            );

            $loan->update([
                'actual_lender_id' => $lender?->id ?: $loan->actual_lender_id,
                'other_lender_name' => $otherLenderName ?: $loan->other_lender_name,
            ]);
        }
    }
}
