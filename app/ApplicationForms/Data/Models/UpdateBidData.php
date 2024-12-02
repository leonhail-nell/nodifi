<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\PreferencesAndPriorities\Requests\UpdatePreferencesAndPrioritiesRequest;
use App\Data\Data;
use App\Enablement\Http\Requests\Bid\UpdateBidDetailsRequest;
use App\Enablement\Quotes\Http\Requests\SaveBidPreferenceRequest;
use App\Enablement\Quotes\Http\Requests\SaveBidSecondaryPreferenceRequest;
use App\Enums\ConsumerAsset\CustomerPriority;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\YesNo;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Optional;

class UpdateBidData extends Data
{
    public function __construct(
        public Optional|string|null $client_additional_payments,
        public Optional|string|null $client_settlement,
        public Optional|string $client_lender_preference,
        public Optional|string $why_this_lender,
        public Optional|Collection $customer_priorities,
        public Optional|string $other_priorities,
        public Optional|string|null $recommendation_cost,
        public Optional|string|null $recommendation_priorities,
        public Optional|string|null $recommendation_needs_objectives,
        public Optional|string|null $recommendation_circumstances,
        public Optional|string|null $recommendation_other,
        public Optional|string|null $tmd_client_fit,
        public Optional|string|null $tmd_client_recommendation_reason,
        public Optional|string|null $tmd_client_recommendation_reason_other,
        public Optional|bool|null $has_changing_circumstances,
        public Optional|string|null $changing_circumstances_details,
        public Optional|bool|null $referral_fee_payment,
        public Optional|string|null $referral_partner_name,
        public Optional|float|null $referral_fee_estimate,
        public Optional|ReferralHubFeeType|null $referral_fee_method,
        public Optional|string|null $alternative_summary,
    ) {}

    public static function fromUpdatePreferencesAndPrioritiesRequest(
        UpdatePreferencesAndPrioritiesRequest $request,
    ): self {
        return static::defaultOptional([
            'client_additional_payments' => $request->optional(
                'preferences.additionalPayments',
                fn ($value) => YesNo::fromBooleanValue($value)?->value
            ),
            'client_settlement' => $request->optional('preferences.preferredSettlement'),
            'client_lender_preference' => $request->optional('preferences.preferredLender') ?: '',
            'why_this_lender' => $request->optional('preferences.lenderReason') ?: '',
            'customer_priorities' => $request->optional(
                'priorities.customerPriorities',
                fn ($values) => collect($values)->map(fn ($value) => CustomerPriority::from($value))
            ) ?: collect(),
            'other_priorities' => $request->optional('priorities.otherCustomerPriorities') ?: '',
        ]);
    }

    public static function fromSaveBidPreferenceRequest(SaveBidPreferenceRequest $request): static
    {
        return static::defaultOptional([
            'recommendation_cost' => $request->input('cost'),
            'recommendation_priorities' => $request->input('customerStatedPriorities'),
            'recommendation_needs_objectives' => $request->input('customerStatedNeedsAndObjectives'),
            'recommendation_circumstances' => $request->input('customerPersonalCircumstances'),
            'recommendation_other' => $request->input('otherRationaleOrComments'),
            'tmd_client_fit' => YesNo::fromBooleanValue($request->boolean('meetsTargetMarketDetermination'))?->value,
            'tmd_client_recommendation_reason_other' => $request->boolean('meetsTargetMarketDetermination')
                ? null
                : $request->input('whyCustomerDoesNotMeetTargetMarket'),
            'referral_fee_payment' => $request->boolean('payingReferralFees'),
            'referral_partner_name' => $request->validated('referralPartnerName'),
            'referral_fee_estimate' => $request->validated('referralFeeEstimate'),
            'referral_fee_method' => $request->validated('referralFeeMethod'),
            'alternative_summary' => $request->input('secondaryLenderReason'),
        ]);
    }

    public static function fromUpdateBidDetailsRequest(UpdateBidDetailsRequest $request): static
    {
        return static::defaultOptional([
            'recommendation_cost' => $request->input('cost'),
            'recommendation_priorities' => $request->input('customerStatedPriorities'),
            'recommendation_needs_objectives' => $request->input('customerStatedNeedsAndObjectives'),
            'recommendation_circumstances' => $request->input('customerPersonalCircumstances'),
            'recommendation_other' => $request->input('otherRationaleOrComments'),
            'tmd_client_fit' => YesNo::fromBooleanValue($request->boolean('meetsTargetMarketDetermination'))?->value,
            'tmd_client_recommendation_reason_other' => $request->boolean('meetsTargetMarketDetermination')
                ? null
                : $request->input('whyCustomerDoesNotMeetTargetMarket'),
            'referral_fee_payment' => $request->boolean('payingReferralFees'),
            'referral_partner_name' => $request->validated('referralPartnerName'),
            'referral_fee_estimate' => $request->validated('referralFeeEstimate'),
            'referral_fee_method' => $request->validated('referralFeeMethod'),
            'alternative_summary' => $request->input('secondaryLenderReason'),
            'has_changing_circumstances' => $request->input('hasChangingCircumstances'),
            'changing_circumstances_details' => $request->input('changingCircumstancesDetails'),
        ]);
    }

    public static function fromSaveBidSecondaryPreferenceRequest(SaveBidSecondaryPreferenceRequest $request): static
    {
        return static::defaultOptional([
            'alternative_summary' => $request->input('recommendationReason'),
        ]);
    }
}
