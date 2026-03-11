<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data;

use App\Data\Data;
use App\Enums\ReferralHubs\ReferralHubAgreementStatus;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Data\ReferralFees\ReferralFeeData;
use App\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Optional;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferralHubData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $logoPath,
        /** @var \App\Enums\ReferralHubs\ReferralHubLoanType[] $loanTypes */
        public readonly array $loanTypes,
        public readonly string $description,
        public readonly bool $available,
        public readonly bool $openForNewAgreements,
        public readonly bool $supportsCoPilot,
        public readonly CarbonInterface $createdAt,
        public readonly ReferralHubAgreementStatus|Optional $agreementStatus,
        /** @var \Illuminate\Support\Collection<\App\ReferralHubs\Data\ReferralFees\ReferralFeeData> $fees */
        public readonly Collection $fees,
        public readonly ?string $email,
        public readonly ?string $phone,
        public readonly ?int $priority,
    ) {}

    public static function fromReferralHub(ReferralHub $referralHub, ?User $user = null): self
    {
        if (filled($user)
            && ! is_null($user->defaultGroup)
            && $agreement = ReferralHubAgreement::forHubAndGroup($referralHub, $user->defaultGroup)->latest()->first()
        ) {
            return new self(
                id: $referralHub->id,
                name: $referralHub->name,
                logoPath: $referralHub->logo_path,
                loanTypes: $referralHub->loan_types?->all() ?: [],
                description: $referralHub->description,
                available: $referralHub->available,
                openForNewAgreements: $referralHub->open_for_new_agreements,
                supportsCoPilot: $referralHub->supports_co_pilot,
                createdAt: $referralHub->created_at,
                agreementStatus: ReferralHubAgreementStatus::fromReferralHubAgreement($agreement),
                fees: $agreement->isActive() || $agreement->isPending()
                    ? ReferralFeeData::fromReferralHubAgreement($agreement)
                    : ReferralFeeData::fromReferralHub($referralHub),
                email: $referralHub->email ?: $referralHub->group->email,
                phone: $referralHub->phone ?: $referralHub->group->phone,
                priority: $referralHub->priority,
            );
        }

        return new self(
            id: $referralHub->id,
            name: $referralHub->name,
            logoPath: $referralHub->logo_path,
            loanTypes: $referralHub->loan_types?->all() ?: [],
            description: $referralHub->description,
            available: $referralHub->available,
            openForNewAgreements: $referralHub->open_for_new_agreements,
            supportsCoPilot: $referralHub->supports_co_pilot,
            createdAt: $referralHub->created_at,
            agreementStatus: Optional::create(),
            fees: ReferralFeeData::fromReferralHub($referralHub),
            email: $referralHub->email ?: $referralHub->group->email,
            phone: $referralHub->phone ?: $referralHub->group->phone,
            priority: $referralHub->priority,
        );
    }
}
