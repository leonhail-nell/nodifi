<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Actions;

use App\ApplicationForms\Data\Models\UpdateBidData;
use App\ApplicationForms\Data\Models\UpdateBidLenderData;
use App\ApplicationForms\Data\Models\UpdateLoanData;
use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Enablement\Actions\UpdateLoanDetails;
use App\Enablement\Data\UpdateLoanDetailsData;
use App\Enums\BidLenderType;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use RuntimeException;

class SaveBidPreference
{
    public function __construct(
        private CalculateStructuredPayments $calculate,
        private UpdateLoanDetails $updateLoanDetails,
    ) {}

    public function __invoke(
        ApplicationQuote $applicationQuote,
        ?Lender $lender,
        ?string $otherLenderName,
        BidLenderType $type,
        UpdateBidData $bidData,
    ): Bid {
        $application = $applicationQuote->application;
        $loan = $application?->loan;
        $bid = $application?->bid ?: ($application?->bid()->save(Bid::make()) ?: null);
        $bidLender = match (true) {
            $type === BidLenderType::Primary && filled($bid?->primary_lender) => $bid->primary_lender,
            $type === BidLenderType::Alternative && filled($bid?->alternative_lender) => $bid->alternative_lender,
            default => ($bid?->bidLenders()->save(BidLender::make([
                'lender_type' => $type->value,
            ])) ?: null),
        };

        throw_if(
            is_null($application) || is_null($loan) || is_null($bid) || is_null($bidLender),
            new RuntimeException(sprintf('Failed to find or create BID data for application quote `%s`', $applicationQuote->id)),
        );

        throw_if(
            filled($applicationQuote->lenderComparison) && is_null($lender),
            new RuntimeException(sprintf('A lender is required for lender comparison application quote `%s`', $applicationQuote->id)),
        );

        $bid->update($bidData->toArray());

        if ($type === BidLenderType::Primary) {
            // Save the primary lender preference actuals on the loan.
            $this->savePrimaryPreferenceToLoan($application, $loan, $applicationQuote, $lender, $otherLenderName);
        }

        if ($type === BidLenderType::Alternative) {
            // When we are saving the secondary lender preference, we save it in the
            // `bid_lenders` table as we have nowhere else in our data model to
            // store the actual loan values for a non-primary preference.
            $this->saveSecondaryPreferenceToBid($bidLender, $applicationQuote, $lender, $otherLenderName);
        }

        return $bid->refresh();
    }

    private function savePrimaryPreferenceToLoan(
        Application $application,
        Loan $loan,
        ApplicationQuote $applicationQuote,
        ?Lender $lender,
        ?string $otherLenderName,
    ): void {
        if (filled($applicationQuote->lenderComparison)) {
            $loan->forceFill([
                'actual_lender_id' => $lender?->id,
                'other_lender_name' => '',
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

    private function saveSecondaryPreferenceToBid(
        BidLender $bidLender,
        ApplicationQuote $applicationQuote,
        ?Lender $lender,
        ?string $otherLenderName,
    ): void {
        if (filled($applicationQuote->lenderComparison)) {
            $bidLender->update([
                'lender_type' => BidLenderType::Alternative->value,
                'lender_name' => $lender?->name,
                ...UpdateBidLenderData::fromQuoteSetting(
                    quoteSetting: $applicationQuote->lenderComparison,
                    lender: $lender,
                )->toArray(),
            ]);
        }

        if (filled($applicationQuote->loanCalculator)) {
            $bidLender->update([
                'lender_type' => BidLenderType::Alternative->value,
                'lender_name' => $otherLenderName ?: $lender?->name,
                ...UpdateBidLenderData::fromAmortisationCalculator(
                    input: $input = $applicationQuote->loanCalculator->input->toInput(),
                    output: $this->calculate->__invoke($input),
                )->toArray(),
            ]);
        }
    }
}
