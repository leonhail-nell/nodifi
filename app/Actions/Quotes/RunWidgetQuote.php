<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Data\Quotes\QuoteSettingData;
use App\Enums\YesNo;
use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;
use App\Http\Requests\Contracts\CanRunQuotes;
use App\Models\Application\QuoteSetting;

class RunWidgetQuote
{
    public function __construct(
        private readonly QuoteController $proxy
    ) {
    }

    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Data\Quotes\ResultData>
     */
    public function __invoke(
        CanRunQuotes $request,
    ) {
        $quoteSetting = QuoteSetting::forceCreate([
            'user_id' => $request->quoteUser()->id,
            'active' => 1,
            'name' => $request->name(),
            'description' => $request->description(),
            'loan_product' => $request->loanProduct()->value,
            'amount_required' => $request->amountRequired(),
            'balloon_requested' => $request->balloonRequested(),
            'term_requested' => $request->termRequestedInMonths()->value,
            'asset_type' => $request->assetType()->value,
            'sub_asset_type' => $request->subAssetType()?->value,
            'vehicle_condition' => $request->assetCondition()->value,
            'vehicle_year' => $request->assetYear(),
            'vendor_type' => $request->saleType()->value,
            'residential_status' => $request->residentialStatus()->value,
            'term_current_residential' => $request->termCurrentResidential(),
            'employment_type' => $request->employmentStatus()->value,
            'term_current_employment' => $request->termCurrentEmployment(),
            'credit_history' => $request->creditStatus()->value,
            'property_owner' => YesNo::fromBooleanValue($request->residentialStatus()->isPropertyOwner())->value,
            'previous_bankrupt' => YesNo::fromBooleanValue($request->previouslyBankrupt())->value,
            'vehicle_purchase_price' => $request->amountRequired(),
            'deposit' => $request->deposit(),
            'payout_amount' => $request->payoutAmount(),
            'credit_score_range' => $request->creditScore(),
            'asset_broker' => $this->assetBroker($request),
            'template' => $request->template(),
            'date_of_birth' => $request->dateOfBirth(),
            'customer_discount_rate' => $this->customerDiscountPercentage($request),
            'requested_broker_fee' => $request->requestedBrokerFee() ?: 0,
        ]);

        $comparisonQuoteSetting = $this->createComparisonQuote($request);

        $this->proxy->runQuoteSetting($quoteSetting);
        $this->proxy->runQuoteSetting($comparisonQuoteSetting);

        return $this->addComparisonToQuote($quoteSetting, $comparisonQuoteSetting);
    }

    private function customerDiscountPercentage(CanRunQuotes $request): ?string
    {
        return (string) $request->quoteUser()->userSetting?->locked_discount
            ?: (string) $request->customerDiscountRate();
    }

    private function assetBroker(CanRunQuotes $request): bool
    {
        return (bool) $request->quoteUser()->userSetting?->asset_broker ?: false;
    }

    private function createComparisonQuote(CanRunQuotes $request): QuoteSetting
    {
        // For compliance reasons we need to do another quote at $30,000 over 60 months and present this as the comparison rate
        // The way the calculation happens in the quote tool is more accurate, however non compliant
        return QuoteSetting::forceCreate([
            'user_id' => $request->quoteUser()->id,
            'active' => 1,
            'name' => $request->name(),
            'loan_product' => $request->loanProduct()->value,
            'amount_required' => 30000,
            'balloon_requested' => 0,
            'term_requested' => 60,
            'asset_type' => $request->assetType()->value,
            'sub_asset_type' => $request->assetType()->value,
            'vehicle_condition' => $request->assetCondition()->value,
            'vehicle_year' => $request->assetYear(),
            'vendor_type' => $request->saleType()->value,
            'residential_status' => $request->residentialStatus()->value,
            'term_current_residential' => $request->termCurrentResidential(),
            'employment_type' => $request->employmentStatus()->value,
            'term_current_employment' => $request->termCurrentEmployment(),
            'credit_history' => $request->creditStatus()->value,
            'property_owner' => YesNo::fromBooleanValue($request->residentialStatus()->isPropertyOwner())->value,
            'previous_bankrupt' => YesNo::fromBooleanValue($request->previouslyBankrupt())->value,
            'vehicle_purchase_price' => $request->amountRequired(),
            'deposit' => 0,
            'payout_amount' => 0,
            'credit_score_range' => 0,
            'asset_broker' => $this->assetBroker($request),
            'template' => 0,
            'date_of_birth' => $request->dateOfBirth(),
            'customer_discount_rate' => $this->customerDiscountPercentage($request),
            'requested_broker_fee' => 0,
        ]);
    }

    private function addComparisonToQuote(QuoteSetting $quoteSetting, QuoteSetting $comparisonQuoteSetting): QuoteSettingData
    {
        $quotes = QuoteSettingData::fromQuoteSetting($quoteSetting);
        $comparisonQuotes = QuoteSettingData::fromQuoteSetting($comparisonQuoteSetting);

        $quotes->results->each(function ($r) use ($comparisonQuotes) {
            $comparisonQuote = $comparisonQuotes->results->first(fn ($cr) => $r->lenderQuoteAlgorithmSlug === $cr->lenderQuoteAlgorithmSlug);
            $r->comparisonRate = $comparisonQuote?->interestRate ?: $r->comparisonRate;
        });

        $this->removeComparisonQuoteSetting($comparisonQuoteSetting);

        return $quotes;
    }

    private function removeComparisonQuoteSetting(QuoteSetting $comparisonQuoteSetting)
    {
        return $comparisonQuoteSetting->delete();
    }
}
