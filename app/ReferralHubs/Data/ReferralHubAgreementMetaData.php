<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data;

use App\Data\Data;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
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
    ) {}

    public static function fromReferralHubAgreement(
        User $user,
        ReferralHub $referralHub,
        ?ReferralHubAgreement $agreement = null,
    ): self {
        $terms = $agreement?->terms ?: $referralHub->terms()->mostRecent()->first() ?: ReferralHubAgreementTerms::default()->first();

        throw_if(is_null($terms), 'Terms cannot be found for referral hub agreement.');
        throw_if(is_null($user->defaultGroup), 'User is not associated with broker group.');

        return new self(
            canExecute: $user->canExecuteReferralHubAgreement(),
            canSend: ! $user->canExecuteReferralHubAgreement(),
            hub: ReferralHubData::fromReferralHub($referralHub, $user),
            terms: ReferralHubAgreementTermsData::fromReferralHubAgreementTerms(
                $terms->name,
                $agreement && $agreement->rendered_terms ? $agreement->rendered_terms : $terms->rendered(
                    broker: $referralHub,
                    referrer: $user->defaultGroup
                )
            ),
            agreement: $agreement ? ReferralHubAgreementData::fromReferralHubAgreement($agreement) : Optional::create(),
        );
    }
}
