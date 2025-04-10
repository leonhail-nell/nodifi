<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Enums\ConsumerAsset\CustomerPriority;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use DateTimeInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BidDetailsData extends Data
{
    public function __construct(
        public LenderDetailsData $primaryLender,
        public BidSecondaryLenderData $secondaryLender,
        public ClientPreferencesData $clientPreferences,
        public FundingInsuranceData $fundingInsurance,
        public string $priorities,
        public string $cost,
        public string $customerStatedPriorities,
        public string $customerStatedNeedsAndObjectives,
        public string $customerPersonalCircumstances,
        public string $otherRationaleOrComments,
        public ?bool $meetsTargetMarketDetermination,
        public string $whyCustomerDoesNotMeetTargetMarket,
        public ?bool $hasChangingCircumstances,
        public string $changingCircumstancesDetails,
        public ?bool $payingReferralFees,
        public string $referralPartnerName,
        public string $referralFeeEstimate,
        public ReferralHubFeeType $referralFeeMethod,
        public string $secondaryLenderReason,
        public ?Money $requestedBalloon,
        public ?DateTimeInterface $documentSentAt,
    ) {}

    public static function fromApplication(Application $application): self
    {
        if (! $application->bid) {
            throw new \Exception('Application does not have a bid');
        }

        return new self(
            primaryLender: LenderDetailsData::fromLoan($application->loan()->firstOrFail()),
            secondaryLender: BidSecondaryLenderData::fromBidLender($application->bid->alternative_lender),
            clientPreferences: ClientPreferencesData::fromLoan($application->loan()->firstOrFail()),
            fundingInsurance: FundingInsuranceData::fromLoan($application->loan()->firstOrFail()),
            priorities: $application->bid
                ->customer_priorities
                ?->implode(fn (CustomerPriority $customerPriority) => $customerPriority->value, ', ') ?? '',
            cost: $application->bid->recommendation_cost ?? '',
            customerStatedPriorities: $application->bid->recommendation_priorities ?? '',
            customerStatedNeedsAndObjectives: $application->bid->recommendation_needs_objectives ?? '',
            customerPersonalCircumstances: $application->bid->recommendation_circumstances ?? '',
            otherRationaleOrComments: $application->bid->recommendation_other ?? '',
            meetsTargetMarketDetermination: YesNo::tryFromNull($application->bid->tmd_client_fit)?->toBoolean(),
            whyCustomerDoesNotMeetTargetMarket: $application->bid->tmd_client_recommendation_reason_other ?? '',
            hasChangingCircumstances: $application->bid->has_changing_circumstances,
            changingCircumstancesDetails: $application->bid->changing_circumstances_details ?? '',
            payingReferralFees: $application->bid->referral_fee_payment,
            referralPartnerName: $application->bid->referral_partner_name ?? '',
            referralFeeEstimate: $application->bid->referral_fee_estimate ?? '',
            referralFeeMethod: $application->bid->referral_fee_method ?? ReferralHubFeeType::FlatFee,
            secondaryLenderReason: $application->bid->alternative_summary ?? '',
            requestedBalloon: Money::makeWhen($application->loan?->requested_balloon),
            documentSentAt: $application->bid->document_sent_at,
        );
    }
}
