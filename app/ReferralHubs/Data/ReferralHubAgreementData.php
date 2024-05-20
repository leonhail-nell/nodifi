<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data;

use App\Data\Data;
use App\Data\UserData;
use App\Models\Application\ReferralHubsAgreements;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferralHubAgreementData extends Data
{
    public function __construct(
        public readonly UserData $createdBy,
        public readonly CarbonInterface $createdAt,
        public readonly ?UserData $executedBy = null,
        public readonly ?CarbonInterface $executedAt = null,
        public readonly ?UserData $terminatedBy = null,
        public readonly ?CarbonInterface $terminatedAt = null,
    ) {
    }

    public static function fromReferralHubsAgreements(ReferralHubsAgreements $agreement): static
    {
        return new static(
            createdBy: UserData::fromUser($agreement->createdBy),
            createdAt: $agreement->created_at,
            executedBy: $agreement->executedBy ? UserData::fromUser($agreement->executedBy) : null,
            executedAt: $agreement->executed_at,
            terminatedBy: $agreement->terminatedBy ? UserData::fromUser($agreement->terminatedBy) : null,
            terminatedAt: $agreement->terminated_at,
        );
    }
}
