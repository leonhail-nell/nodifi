<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CpddDetailsData extends Data
{
    public function __construct(
        public LenderDetailsData $primaryLender,
        public FundingInsuranceData $fundingInsurance,
        public ClientPreferencesData $clientPreferences,
        public string $priorities,
        public string $recommendationReason,
        public ?bool $meetsTargetMarket,
        public string $whyDoesNotMeetTargetMarket,
        public ?bool $payingReferralFees,
        public string $referralPartnerName,
        public string $referralFeeEstimate,
        public ReferralHubFeeType $referralFeeMethod,
        public bool $documentSent,
        public ?bool $hasChangingCircumstances,
        public string $changingCircumstancesDetails,
        public ?Money $requestedBalloon,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self(
            primaryLender: LenderDetailsData::fromLoan($application->loan()->firstOrFail()),
            fundingInsurance: FundingInsuranceData::fromLoan($application->loan()->firstOrFail()),
            clientPreferences: ClientPreferencesData::fromLoan($application->loan()->firstOrFail()),
            priorities: $application->creditProposalDisclosure?->formatPriorities() ?? '',
            recommendationReason: $application->creditProposalDisclosure->tmd_client_recommendation_reason ?? '',
            meetsTargetMarket: $application->creditProposalDisclosure?->tmd_client_fit,
            whyDoesNotMeetTargetMarket: $application->creditProposalDisclosure->tmd_client_recommendation_reason_other ?? '',
            payingReferralFees: $application->creditProposalDisclosure?->referral_payment,
            referralPartnerName: $application->creditProposalDisclosure?->referral_partner_name ?: $application->referredBy?->defaultGroup?->name ?? '',
            referralFeeEstimate: $application->creditProposalDisclosure?->referral_fee_estimate ?: (string) $application->actual_partner_split,
            referralFeeMethod: $application->creditProposalDisclosure->referral_fee_method ?? ReferralHubFeeType::FlatFee,
            documentSent: $application->creditProposalDisclosure?->isSent() ?? false,
            hasChangingCircumstances: $application->creditProposalDisclosure?->has_changing_circumstances,
            changingCircumstancesDetails: $application->creditProposalDisclosure?->changing_circumstances_details ?: '',
            requestedBalloon: Money::makeWhen($application->loan?->requested_balloon),
        );
    }
}
