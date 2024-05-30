<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data;

use App\Data\Data;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreements;
use App\User;
use Carbon\CarbonInterface;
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
        public readonly CarbonInterface $createdAt,
        public readonly bool|Optional $hasAgreement,
    ) {
    }

    public static function fromReferralHub(ReferralHub $referralHub, ?User $user = null): static
    {
        return new static(
            id: $referralHub->id,
            name: $referralHub->name,
            logoPath: $referralHub->logo_path,
            loanTypes: $referralHub->loan_types?->all() ?? [],
            description: $referralHub->description,
            available: $referralHub->available,
            createdAt: $referralHub->created_at,
            hasAgreement: filled($user)
                ? ReferralHubAgreements::forHubAndGroup($referralHub, $user->defaultGroup)->count() > 0
                : Optional::create(),
        );
    }
}
