<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Data\Quotes\ResultData;
use App\Enums\YesNo;
use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;
use App\Http\Requests\Contracts\CanRunQuotes;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use Illuminate\Http\Request;

class RunQuote
{
    public function __construct(
        private readonly QuoteController $proxy
    ) {
    }

    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Data\Quotes\ResultData>
     */
    public function __invoke(
        CanRunQuotes&Request $request,
    ) {
        $request->replace([
            'abn_registered_term' => $request->abnRegisteredTerm(),
            'active' => 1,
            'amount_required' => (string) $request->amountRequired(),
            'applicant_type' => null,
            'asset_type' => $request->assetType()->value,
            'balloon_requested' => $request->balloonRequested(),
            'business_in_operation_term' => null,
            'business_income_verification_method' => $request->businessIncomeVerificationMethod()?->value,
            'created_at' => null,
            'credit_history' => $request->creditStatus()->value,
            'credit_score_range' => $request->creditScore(),
            'customer_discount_rate' => $request->customerDiscountRate(),
            'date_of_birth' => $request->dateOfBirth(),
            'deposit' => 0,
            'description' => $request->description(),
            'employment_type' => $this->getEmploymentStatus($request->employmentStatus()),
            'gap_between_jobs' => null,
            'gst_registered_term' => $request->gstRegisteredTerm(),
            'loan_product' => $request->loanProduct()->value,
            'name' => $request->name(),
            'nvic' => $request->nvic(),
            'payment_terms' => null,
            'payout_amount' => 0,
            'previous_bankrupt' => YesNo::fromBooleanValue($request->previouslyBankrupt())->value,
            'brokerage_amount' => $request->brokerageAmount(),
            'requested_broker_fee' => $request->requestedBrokerFee(),
            'requested_writing_rate' => $request->preferredRate,
            'residential_status' => $request->residentialStatus()->value,
            'retail_value' => null,
            'dealer_retail' => null,
            'status' => null,
            'sub_asset_type' => $request->subAssetType()?->value,
            'term_current_employment' => $request->termCurrentEmployment(),
            'term_current_residential' => $request->termCurrentResidential(),
            'term_previous_employment' => null,
            'term_previous_residential' => null,
            'term_requested' => (string) $request->termRequestedInMonths()->value,
            'trade_low' => 0,
            'trade_value' => 0,
            'updated_at' => null,
            'vehicle_body_type' => null,
            'vehicle_condition' => $request->assetCondition()->value,
            'vehicle_doors' => null,
            'vehicle_fuel_type' => null,
            'vehicle_glasses_description' => null,
            'vehicle_gross_mass' => null,
            'vehicle_make' => null,
            'vehicle_model' => null,
            'vehicle_purchase_price' => '50000',
            'vehicle_rrp' => null,
            'vehicle_series' => null,
            'vehicle_transmission' => null,
            'vehicle_variant' => null,
            'vehicle_year' => $request->assetYear(),
            'vendor_type' => $request->saleType()->value,
            'property_owner' => YesNo::fromBooleanValue($request->propertyOwner())->value,
            'vehicle_known' => 'No',
            'is_gst_registered' => $request->isGstRegistered(),
            'asset_broker' => 'Yes',
            'use_defaults' => 'No',
        ]);

        $response = $this->proxy->run($request);

        $lenderQuoteAlgorithms = LenderQuoteAlgorithm::with('lender')->get();

        return collect(data_get($response, 'data.attributes.output.lenders'))
            ->where('quotable', 'Yes')
            ->map(fn ($data, $lenderQuoteAlgorithmSlug) => ResultData::fromQuoteResultArray(
                $lenderQuoteAlgorithmSlug,
                $lenderQuoteAlgorithms->firstWhere('slug', $lenderQuoteAlgorithmSlug)?->lender->slug ?: '',
                $request->amountRequired(),
                $data,
            ))
            ->values();
    }

    public function getEmploymentStatus(EmploymentJobStatus $status): string
    {
        return match ($status) {
            EmploymentJobStatus::fullTime() => 'Full Time',
            EmploymentJobStatus::partTime() => 'Part Time',
            EmploymentJobStatus::casual() => 'Casual',
            EmploymentJobStatus::contract() => 'Contract',
            EmploymentJobStatus::selfEmployedSoleTrader() => 'Self Employed - Sole Trader',
            EmploymentJobStatus::selfEmployedCompany() => 'Self Employed - Company',
        };
    }
}
