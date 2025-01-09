<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data;

use App\Data\Data;
use App\Models\Application\ReferralHubAgreement;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferralHubOwnedAgreementData extends Data
{
    public function __construct(
        public readonly ReferralHubData $hub,
        public readonly ReferralHubAgreementTermsData $terms,
        public readonly ReferralHubAgreementData $agreement,
    ) {}

    public static function fromReferralHubAgreement(
        ReferralHubAgreement $agreement,
    ): self {
        return new self(
            hub: ReferralHubData::fromReferralHub($agreement->referralHub),
            terms: ReferralHubAgreementTermsData::fromReferralHubAgreementTerms(
                $agreement->terms->name,
                $agreement->rendered_terms ?: $agreement->terms->rendered(
                    broker: $agreement->referralHub->group,
                    referrer: $agreement->group
                )
            ),
            agreement: ReferralHubAgreementData::fromReferralHubAgreement($agreement),
        );
    }
}
