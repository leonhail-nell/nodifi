<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data;

use App\Data\Data;
use App\Models\Application\ReferralHub;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferralHubData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $logoPath,
        /** @var \app\Enums\ReferralHubs\ReferralHubLoanType[] $loanTypes */
        public array $loanTypes,
        public string $description,
        public bool $hasAgreement,
        public bool $available,
        public CarbonInterface $createdAt,
    ) {
    }

    public static function fromReferralHub(ReferralHub $referralHub): static
    {
        return new static(
            id: $referralHub->id,
            name: $referralHub->name,
            logoPath: $referralHub->logo_path,
            loanTypes: $referralHub->loan_types?->all() ?? [],
            description: $referralHub->description,
            hasAgreement: true,
            available: $referralHub->available,
            createdAt: $referralHub->created_at,
        );
    }
}
