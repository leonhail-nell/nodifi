<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects\Quotes;

use App\Models\Application\QuoteSetting;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;

final readonly class QuoteSettingData
{
    public function __construct(
        public string $loanProduct,
        public string $termRequested,
        public string $paymentTerms,
        public Money $balloonAmount,
        public Money $vehiclePurchasePrice,
        public Money $deposit,
        public Money $tradeValue,
        public Money $amountRequired,
        public string $assetType,
        public string $vendorType,
        public string $vehicleCondition,
        public string $vehicleYear,
        public string $vehicleMake,
        public string $vehicleVariant,
        public string $nvic,
        public string $employmentType,
        public string $creditDefaults,
        public string $previousBankrupt,
        public string $residentialStatus,
        /** @param  \Illuminate\Support\Collection<array-key, \App\Documents\DataTransferObjects\Quotes\QuoteResultsData>  $selectedLenders */
        public Collection $selectedLenders,
    ) {}

    /**
     * @param  \Illuminate\Support\Collection<array-key, string>  $selectedLenders
     */
    public static function fromQuoteSettingAndLenders(QuoteSetting $quoteSetting, Collection $selectedLenders): static
    {
        $lenderResults = data_get(
            json_decode(data_get($quoteSetting, 'quote.results', ''), true),
            'lenders'
        );

        return new self(
            loanProduct: $quoteSetting->loan_product ?: '',
            termRequested: $quoteSetting->term_requested ?
                sprintf('%s Months', $quoteSetting->term_requested)
                : '',
            paymentTerms: $quoteSetting->payment_terms ?: '',
            balloonAmount: Money::make($quoteSetting->balloon_requested),
            vehiclePurchasePrice: Money::make($quoteSetting->vehicle_purchase_price),
            deposit: Money::make($quoteSetting->deposit),
            tradeValue: Money::make($quoteSetting->trade_value),
            amountRequired: Money::make($quoteSetting->amount_required),
            assetType: $quoteSetting->asset_type ?: '',
            vendorType: $quoteSetting->vendor_type ?: '',
            vehicleCondition: $quoteSetting->vehicle_condition ?: '',
            vehicleYear: $quoteSetting->vehicle_year ?: '',
            vehicleMake: $quoteSetting->vehicle_make ?: '',
            vehicleVariant: $quoteSetting->vehicle_variant ?: '',
            nvic: $quoteSetting->nvic ?: '',
            employmentType: $quoteSetting->employment_type ?: '',
            creditDefaults: $quoteSetting->credit_history ?: '',
            previousBankrupt: $quoteSetting->previous_bankrupt ?: '',
            residentialStatus: $quoteSetting->residential_status ?: '',
            selectedLenders: filled($lenderResults)
                ? collect($lenderResults)
                    ->map(QuoteResultsData::fromQuoteResultArrayAndSlug(...))
                    ->filter(fn (QuoteResultsData $result): bool => $result->isQuotable && $selectedLenders->contains($result->lenderQuoteAlgorithmSlug))
                    ->values()
                : collect(),
        );
    }
}
