<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Data\Quotes\QuoteSettingData;
use App\Enums\YesNo;
use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;
use App\Http\Requests\Contracts\CanRunQuotes;
use App\Models\Application\QuoteSetting;

class RunQuote
{
    public function __construct(
        private readonly QuoteController $proxy
    ) {
    }

    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Data\Quotes\ResultData>
     */
    public function __invoke(CanRunQuotes $request)
    {
        $quoteSetting = QuoteSetting::forceCreate([
            'user_id' => $request->quoteUser()->id,
            'active' => 1,
            'name' => $request->name(),
            'loan_product' => $request->loanProduct()->value,
            'amount_required' => $request->amountRequired(),
            'balloon_requested' => $request->balloonRequested(),
            'term_requested' => $request->termRequestedInMonths(),
            'asset_type' => $request->assetType()->toAssetType()->value,
            'sub_asset_type' => $request->assetType()->toAssetTypeLeisure()?->value,
            'vehicle_condition' => $request->assetCondition()->value,
            'vehicle_year' => $request->assetYear(),
            'vendor_type' => $request->saleType()->value,
            'residential_status' => $request->residentialStatus()->value,
            'term_current_residential' => $request->residentialMoveInDate(),
            'employment_type' => $request->employmentStatus()->value,
            'term_current_employment' => $request->employmentStartDate(),
            'credit_history' => $request->creditStatus()->value,
            'property_owner' => YesNo::fromBooleanValue($request->residentialStatus()->isPropertyOwner())->value,
            'previous_bankrupt' => YesNo::fromBooleanValue($request->previouslyBankrupt())->value,
            'vehicle_purchase_price' => $request->amountRequired(),
            'deposit' => 0,
            'payout_amount' => 0,
            'credit_score_range' => 0,
            'asset_broker' => $this->assetBroker($request),
            'template' => 1,
            'date_of_birth' => $request->dateOfBirth(),
            'customer_discount_rate' => $this->customerDiscountPercentage($request),
            'requested_broker_fee' => $request->requestedBrokerFee(),
        ]);

        // For compliance reasons we need to do another quote at $30,000 over 60 months and present this as the comparison rate
        // The way the calculation happens in the quote tool is more accurate, however non compliant
        $comparisonRateQuoteSetting = QuoteSetting::forceCreate([
            'user_id' => $request->quoteUser()->id,
            'active' => 1,
            'name' => $request->name(),
            'loan_product' => $request->loanProduct()->value,
            'amount_required' => 30000,
            'balloon_requested' => 0,
            'term_requested' => 60,
            'asset_type' => $request->assetType()->toAssetType()->value,
            'sub_asset_type' => $request->assetType()->toAssetTypeLeisure()?->value,
            'vehicle_condition' => $request->assetCondition()->value,
            'vehicle_year' => $request->assetYear(),
            'vendor_type' => $request->saleType()->value,
            'residential_status' => $request->residentialStatus()->value,
            'term_current_residential' => $request->residentialMoveInDate(),
            'employment_type' => $request->employmentStatus()->value,
            'term_current_employment' => $request->employmentStartDate(),
            'credit_history' => $request->creditStatus()->value,
            'property_owner' => YesNo::fromBooleanValue($request->residentialStatus()->isPropertyOwner())->value,
            'previous_bankrupt' => YesNo::fromBooleanValue($request->previouslyBankrupt())->value,
            'vehicle_purchase_price' => $request->amountRequired(),
            'deposit' => 0,
            'payout_amount' => 0,
            'credit_score_range' => 0,
            'asset_broker' => $this->assetBroker($request),
            'template' => 1,
            'date_of_birth' => $request->dateOfBirth(),
            'customer_discount_rate' => $this->customerDiscountPercentage($request),
            'requested_broker_fee' => 0,
        ]);

        $this->proxy->runQuoteSetting($quoteSetting);
        $this->proxy->runQuoteSetting($comparisonRateQuoteSetting);

        $quotes = QuoteSettingData::fromQuoteSetting($quoteSetting);
        $quotesComparisonRate = QuoteSettingData::fromQuoteSetting($comparisonRateQuoteSetting);

        $quotes->results->each(function ($r) use ($quotesComparisonRate) {
            $comparisonQuote = $quotesComparisonRate->results->first(fn ($cr) => $r->lenderQuoteAlgorithmSlug === $cr->lenderQuoteAlgorithmSlug);
            $r->comparisonRate = $comparisonQuote?->interestRate ?: $r->comparisonRate;
        });

        return $quotes;

    }

    private function customerDiscountPercentage(CanRunQuotes $request): float
    {
        return $request->quoteUser()->userSetting?->locked_discount
            ?: $request->customerDiscountPercentage();
    }

    private function assetBroker(CanRunQuotes $request): bool
    {
        return (bool) $request->quoteUser()->userSetting?->asset_broker ?: false;
    }
}
