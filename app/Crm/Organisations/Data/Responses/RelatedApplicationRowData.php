<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Data\Data;
use App\Models\Application\Business;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class RelatedApplicationRowData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $applicationGuid,
        /** @var \App\Nodifi\Enum\Kinds\Part[] $roles */
        public readonly array $roles,
        public readonly ?string $applicant,
        public readonly ?string $description,
        public readonly ?ApplicationStatus $status,
        public readonly ?string $lender,
        public readonly ?CarbonInterface $lastUpdated,
    ) {}

    public static function fromBusiness(Business $business): self
    {
        return new self(
            id: $business->application?->id ?: '',
            applicationGuid: $business->application?->guid ?: '',
            roles: $business->parentParts->pluck('kind_id')->unique()->toArray(),
            applicant: $business->application?->name,
            description: $business->application?->loan?->description,
            status: $business->application?->status,
            lender: $business->application?->loan?->lender_name,
            lastUpdated: $business->application?->updated_at,
        );
    }
}
