<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Data\Quotes\ResultData;
use App\Enums\Quote\BrokerageMethod;
use App\Enums\Quote\ElectricVehicle;
use App\Enums\YesNo;
use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;
use App\Http\Requests\Contracts\CanRunQuotes;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;

class RunQuote
{
    public function __construct(
        private readonly QuoteController $proxy,
    ) {}

    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Data\Quotes\ResultData>
     */
    public function __invoke(
        CanRunQuotes&Request $request,
    ) {
        $request->replace([
            'abn_registered_term' => $request->abnRegisteredTerm()
                ? Date::now()->diffInDays($request->abnRegisteredTerm(), absolute: true) / 365
                : null,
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
            'date_of_birth' => $request->dateOfBirth()?->format('Y-m-d'),
            'deposit' => $request->deposit(),
            'description' => $request->description(),
            'employment_type' => $this->employmentStatus($request->employmentStatus()),
            'gap_between_jobs' => null,
            'gst_registered_term' => $request->gstRegisteredTerm
                ? Date::now()->diffInDays($request->gstRegisteredTerm(), absolute: true) / 365
                : 0,
            'loan_product' => $request->loanProduct()->value,
            'name' => $request->name(),
            'nvic' => $request->nvic(),
            'payment_terms' => $request->paymentTerms()->value,
            'payout_amount' => $request->payoutAmount(),
            'previous_bankrupt' => filled($request->previouslyBankrupt()) ? YesNo::fromBooleanValue($request->previouslyBankrupt())?->value : YesNo::No->value,
            'brokerage_amount' => $request->brokerageMethod()?->value === BrokerageMethod::Percentage?->value
                ? (float) (bcmul(bcdiv((string) $request->vehiclePurchasePrice(), '100'), (string) $request->brokerageAmount()))
                : $request->brokerageAmount(),
            'requested_broker_fee' => $request->requestedBrokerFee(),
            'requested_writing_rate' => $request->preferredRate() ?? '0',
            'residential_status' => $this->residentialSituation($request->residentialStatus()),
            'retail_value' => $request->assetRetailValue(),
            'dealer_retail' => $request->assetDealerValue(),
            'status' => null,
            'sub_asset_type' => $request->subAssetType()?->value,
            'term_current_employment' => $request->termCurrentEmployment()?->format('Y-m-d H:i:s'),
            'term_current_residential' => $request->termCurrentResidential()?->format('Y-m-d H:i:s'),
            'term_previous_employment' => null,
            'term_previous_residential' => null,
            'term_requested' => (string) $request->termRequestedInMonths()->value,
            'trade_low' => 0,
            'trade_value' => $request->tradeInValue(),
            'updated_at' => null,
            'vehicle_body_type' => null,
            'vehicle_condition' => $request->assetCondition()->value,
            'vehicle_doors' => null,
            'vehicle_fuel_type' => null,
            'vehicle_glasses_description' => null,
            'vehicle_gross_mass' => null,
            'vehicle_make' => null,
            'vehicle_model' => null,
            'vehicle_purchase_price' => (string) $request->vehiclePurchasePrice(),
            'vehicle_rrp' => null,
            'vehicle_series' => null,
            'vehicle_transmission' => null,
            'vehicle_variant' => null,
            'vehicle_year' => (string) $request->assetYear(),
            'vendor_type' => $this->saleType($request->saleType()),
            'property_owner' => YesNo::fromBooleanValue($request->propertyOwner())?->value,
            'is_gst_registered' => YesNo::fromBooleanValue($request->isGstRegistered())?->value,
            'asset_broker' => YesNo::fromBooleanValue(Auth::user()->userSetting->asset_broker)?->value ?? 'No',
            'electric_vehicle' => $request->electricVehicle()?->value ?: ElectricVehicle::No->value,
            'has_credit_score' => YesNo::fromBooleanValue($request->hasCreditScore())?->value ?? false,
            'use_defaults' => 'No',
        ]);

        Log::info('Payload: '.json_encode($request->toArray(), JSON_PRETTY_PRINT));

        $response = $this->proxy->run($request);

        $lenderQuoteAlgorithms = LenderQuoteAlgorithm::with('lender')->get();

        return collect(data_get($response, 'data.attributes.output.lenders'))
            ->where('quotable', 'Yes')
            ->map(fn ($data, $lenderQuoteAlgorithmSlug) => ResultData::fromQuoteResultArray(
                $lenderQuoteAlgorithmSlug,
                $lenderQuoteAlgorithms->firstWhere('slug', $lenderQuoteAlgorithmSlug)?->lender?->slug ?: '',
                $request->amountRequired(),
                $data,
            ))
            ->values();
    }

    public function employmentStatus(EmploymentJobStatus $status): string
    {
        return match ($status) {
            EmploymentJobStatus::fullTime() => 'Full Time',
            EmploymentJobStatus::partTime() => 'Part Time',
            EmploymentJobStatus::casual() => 'Casual',
            EmploymentJobStatus::contract() => 'Contract',
            EmploymentJobStatus::selfEmployedSoleTrader() => 'Self Employed - Sole Trader',
            EmploymentJobStatus::selfEmployedCompany() => 'Self Employed - Company',
            default => $status->value
        };
    }

    public function saleType(SaleType $saleType): string
    {
        return match ($saleType) {
            SaleType::saleBuyback() => 'Sale & Buy Back',
            default => $saleType->value
        };
    }

    public function residentialSituation(ResidentialSituation $residentialSituation): string
    {
        return match ($residentialSituation) {
            ResidentialSituation::livingWithParents() => 'Living with Parents',
            ResidentialSituation::mortgageOwnerOccupied() => 'Mortgage',
            ResidentialSituation::renterAgent() => 'Renter Agent',
            default => $residentialSituation->value
        };
    }
}
