<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data;

use App\Data\Data;
use App\Data\Groups\GroupListData;
use App\Data\Users\TeamMember;
use App\Enums\ReferralHubs\ReferralHubAgreementStatus;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Data\ReferralFees\ReferralFeeData;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Optional;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferralHubAgreementData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly GroupListData $group,
        public readonly TeamMember $createdBy,
        public readonly CarbonInterface $createdAt,
        public readonly TeamMember|Optional $executedBy,
        public readonly CarbonInterface|Optional $executedAt,
        public readonly TeamMember|Optional $terminatedBy,
        public readonly CarbonInterface|Optional $terminatedAt,
        public readonly ReferralHubAgreementStatus $status,
        public readonly ?string $documentPath,
        public readonly ?string $documentUrl,
        /** @var \Illuminate\Support\Collection<\App\ReferralHubs\Data\ReferralFees\ReferralFeeData> $fees */
        public readonly Collection $fees,
    ) {}

    public static function fromReferralHubAgreement(ReferralHubAgreement $agreement): static
    {
        throw_if(is_null($agreement->createdBy), 'Agreement author is not specified.');

        return new static(
            id: $agreement->id,
            group: GroupListData::fromGroup($agreement->group),
            createdBy: TeamMember::fromUser($agreement->createdBy),
            createdAt: $agreement->created_at,
            executedBy: $agreement->executedBy ? TeamMember::fromUser($agreement->executedBy) : Optional::create(),
            executedAt: $agreement->executed_at ? $agreement->executed_at : Optional::create(),
            terminatedBy: $agreement->terminatedBy ? TeamMember::fromUser($agreement->terminatedBy) : Optional::create(),
            terminatedAt: $agreement->terminated_at ? $agreement->terminated_at : Optional::create(),
            status: ReferralHubAgreementStatus::fromReferralHubAgreement($agreement),
            documentPath: $agreement->document_path,
            documentUrl: $agreement->document_url,
            fees: ReferralFeeData::fromReferralHubAgreement($agreement),
        );
    }
}
