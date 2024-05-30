<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data;

use App\Data\Data;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreements;
use App\Models\Application\ReferralHubAgreementTerms;
use App\User;
use Spatie\LaravelData\Optional;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferralHubAgreementMetaData extends Data
{
    public function __construct(
        public readonly bool $canExecute,
        public readonly bool $canSend,
        public readonly ReferralHubData $hub,
        public readonly ReferralHubAgreementTermsData $terms,
        public readonly ReferralHubAgreementData|Optional $agreement,
    ) {
    }

    public static function fromReferralHubAgreement(
        User $user,
        ReferralHub $referralHub,
        ?ReferralHubAgreements $agreement = null,
    ): self {
        return new self(
            canExecute: $user->isPrincipalInGroup(),
            canSend: ! $user->isPrincipalInGroup(),
            hub: ReferralHubData::fromReferralHub($referralHub, $user),
            terms: ReferralHubAgreementTermsData::fromReferralHubAgreementTerms(
                $agreement->terms ?? ReferralHubAgreementTerms::mostRecent()->firstOrFail()
            ),
            agreement: $agreement ? ReferralHubAgreementData::fromReferralHubAgreement($agreement) : Optional::create(),
        );
    }
}
