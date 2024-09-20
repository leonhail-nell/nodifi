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
        /** @var \App\Enablement\Data\Responses\PartnerTrusteeData[] $partners */
        public array $partners,
        /** @var \App\Enablement\Data\Responses\PartnerTrusteeData[] $trustees */
        public array $trustees,
        /** @var \App\Enablement\Data\Responses\DirectorBeneficialOwnerData[] $beneficialOwners */
        public array $beneficialOwners,
        /** @var \App\Enablement\Data\Responses\DirectorBeneficialOwnerData[] $directors */
        public array $directors,
    ) {}

    public static function fromBusiness(Business $business): self
    {
        return new self(
            partners: $business->partners->map(PartnerTrusteeData::fromPart(...))->all(),
            trustees: $business->trustees->map(PartnerTrusteeData::fromPart(...))->all(),
            beneficialOwners: $business->beneficiaries->map(DirectorBeneficialOwnerData::fromPart(...))->all(),
            directors: $business->directors->map(DirectorBeneficialOwnerData::fromPart(...))->all(),
        );
    }
}
