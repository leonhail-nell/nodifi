<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Models\Application\Business;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessChildrenData extends Data
{
    public function __construct(
        /** @var \App\Enablement\Data\Responses\BusinessPartData[] $partners */
        public array $partners,
        /** @var \App\Enablement\Data\Responses\BusinessPartData[] $trustees */
        public array $trustees,
        /** @var \App\Enablement\Data\Responses\BusinessPartData[] $beneficialOwners */
        public array $beneficialOwners,
        /** @var \App\Enablement\Data\Responses\BusinessPartData[] $directors */
        public array $directors,
    ) {}

    public static function fromBusiness(Business $business): self
    {
        return new self(
            partners: $business->partners->map(BusinessPartData::fromPart(...))->all(),
            trustees: $business->trustees->map(BusinessPartData::fromPart(...))->all(),
            beneficialOwners: $business->beneficiaries->map(BusinessPartData::fromPart(...))->all(),
            directors: $business->directors->map(BusinessPartData::fromPart(...))->all(),
        );
    }
}
