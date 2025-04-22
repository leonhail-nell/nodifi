<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Actions;

use App\ApplicationForms\Data\Models\UpdateCreditProposalDisclosureData;
use App\ApplicationForms\Data\Models\UpdateLoanData;
use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Enablement\Actions\UpdateLoanDetails;
use App\Enablement\Data\UpdateLoanDetailsData;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Lender;
use RuntimeException;

class SaveCpddPreference
{
    public function __construct(
        private CalculateStructuredPayments $calculate,
        private UpdateLoanDetails $updateLoanDetails,
    ) {}

    public function __invoke(
        ApplicationQuote $applicationQuote,
        ?Lender $lender,
        ?string $otherLenderName,
        UpdateCreditProposalDisclosureData $cpddData,
    ): CreditProposalDisclosure {
        $application = $applicationQuote->application;
        $loan = $application?->loan;
        $cpdd = $application?->creditProposalDisclosure ?: $application?->creditProposalDisclosures()->save(CreditProposalDisclosure::make()) ?: null;

        throw_if(
            is_null($application) || is_null($cpdd) || is_null($loan),
            new RuntimeException(sprintf('Failed to find or create CPDD data for application quote `%s`', $applicationQuote->id)),
        );

        throw_if(
            filled($applicationQuote->lenderComparison) && is_null($lender),
            new RuntimeException(sprintf('A lender is required for lender comparison application quote `%s`', $applicationQuote->id)),
        );

        if (filled($lender)) {
            $cpdd->lender()->associate($lender);
        }

        $cpdd->update([
            'lender_name' => $lender?->name,
            ...$cpddData->toArray(),
        ]);

        if (filled($applicationQuote->lenderComparison)) {
            $loan->forceFill([
                'actual_lender_id' => $lender?->id,
                'other_lender_name' => '',
                ...UpdateLoanData::fromQuoteSettingActuals(
                    quoteSetting: $applicationQuote->lenderComparison,
                    lender: $lender,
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

        return $cpdd->refresh();
    }
}
