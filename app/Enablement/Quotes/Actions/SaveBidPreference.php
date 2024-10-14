<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Actions;

use App\ApplicationForms\Data\Models\UpdateBidData;
use App\ApplicationForms\Data\Models\UpdateBidLenderData;
use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Enums\BidLenderType;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Calculator;
use App\Models\Application\Lender;
use App\Models\Application\QuoteSetting;
use RuntimeException;

class SaveBidPreference
{
    public function __construct(
        private CalculateStructuredPayments $calculate,
    ) {}

    public function __invoke(
        ApplicationQuote $applicationQuote,
        Lender $lender,
        BidLenderType $type,
        UpdateBidData $bidData,
    ): Bid {
        $application = $applicationQuote->application;
        $bid = $application?->bid ?: ($application?->bid()->save(Bid::make()) ?: null);
        $bidLender = match (true) {
            $type === BidLenderType::Primary && filled($bid?->primary_lender) => $bid->primary_lender,
            $type === BidLenderType::Alternative && filled($bid?->alternative_lender) => $bid->alternative_lender,
            default => ($bid?->bidLenders()->save(BidLender::make([
                'lender_type' => $type->value,
            ])) ?: null),
        };

        throw_if(
            is_null($application) || is_null($bid) || is_null($bidLender),
            new RuntimeException(sprintf('Failed to find or create BID data for application quote `%s`', $applicationQuote->id)),
        );

        $bid->update($bidData->toArray());

        $quote = $applicationQuote->lenderComparison ?: $applicationQuote->loanCalculator;
        $bidLenderData = match (true) {
            $quote instanceof QuoteSetting => UpdateBidLenderData::fromQuoteSetting(
                quoteSetting: $quote,
                lender: $lender,
            ),
            $quote instanceof Calculator => UpdateBidLenderData::fromAmortisationCalculator(
                input: $input = $quote->input,
                output: $this->calculate->__invoke($input->toInput()),
            ),
            default => UpdateBidLenderData::defaultOptional(),
        };

        $bidLender->update([
            'lender_type' => $type->value,
            'lender_name' => $lender->name,
            ...$bidLenderData->toArray(),
        ]);

        return $bid->refresh();
    }
}
