<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Data\Quotes\QuoteSettingData;
use App\Data\Quotes\ResultData;
use App\Enums\YesNo;
use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;
use App\Http\Requests\Contracts\CanRunQuotes;
use App\Models\Application\QuoteSetting;
use Spatie\LaravelData\DataCollection;

class CreateQuoteSetting
{
    public function __construct(
        private readonly QuoteController $proxy,
    ) {}

    /**
     * @return DataCollection<array-key, ResultData>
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
            'balloon_method' => $request->balloonMethod(),
            'balloon_percentage' => $request->balloonPercentage(),
            'term_requested' => $request->termRequestedInMonths()->value,
            'asset_type' => $request->assetType()->value,
            'sub_asset_type' => $request->subAssetType()?->value,
            'electric_vehicle' => $request->electricVehicle()?->value,
            'vehicle_condition' => $request->assetCondition()->value,
            'vehicle_year' => $request->assetYear(),
            'vendor_type' => $request->saleType()->value,
            'residential_status' => $request->residentialStatus()->value,
            'term_current_residential' => $request->termCurrentResidential(),
            'employment_type' => $request->employmentStatus()->value,
            'term_current_employment' => $request->termCurrentEmployment(),
            'term_previous_employment' => '0',
            'credit_history' => $request->creditStatus()->value,
            'property_owner' => YesNo::fromBooleanValue($request->residentialStatus()->isPropertyOwner())->value,
            'previous_bankrupt' => YesNo::fromBooleanValue($request->previouslyBankrupt())->value,
            'vehicle_purchase_price' => $request->vehiclePurchasePrice(),
            'deposit' => $request->deposit(),
            'payout_amount' => $request->payoutAmount(),
            'credit_score_range' => $request->creditScore(),
            'asset_broker' => YesNo::fromBooleanValue($this->assetBroker($request))->value,
            'brokerage_amount' => $request->brokerageAmount(),
            'brokerage_method' => $request->brokerageMethod()?->value,
            'gst_registered_term' => $request->gstRegisteredTerm(),
            'abn_registered_term' => $request->abnRegisteredTerm(),
            'template' => $request->template(),
            'date_of_birth' => $request->dateOfBirth(),
            'requested_writing_rate' => $request->preferredRate() ?? '0',
            'customer_discount_rate' => $this->customerDiscountPercentage($request),
            'requested_broker_fee' => $request->requestedBrokerFee() ?: 0,
            'payment_terms' => $request->paymentTerms()->value,
            'nvic' => $request->nvic(),
            'business_income_verification_method' => $request->businessIncomeVerificationMethod()?->value,
            'trade_value' => $request->tradeInValue(),
        ]);

        $this->proxy->runQuoteSetting($quoteSetting);

        return QuoteSettingData::fromQuoteSetting($quoteSetting);
    }

    private function customerDiscountPercentage(CanRunQuotes $request): ?string
    {
        return (string) $request->quoteUser()->userSetting?->locked_discount
            ?: $request->customerDiscountRate();
    }

    private function assetBroker(CanRunQuotes $request): int
    {
        return $request->quoteUser()->userSetting?->asset_broker ?: 0;
    }
}
