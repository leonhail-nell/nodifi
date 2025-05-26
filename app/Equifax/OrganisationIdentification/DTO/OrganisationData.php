<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\DTO;

use App\Data\Data;
use App\Equifax\OrganisationIdentification\Data\OrganisationResult;
use Illuminate\Support\Str;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class OrganisationData extends Data
{
    public function __construct(
        public string $id,
        public string $organisationName,
        public string $organisationType,
        public string $abn,
        public string $acn,
        public string $state,
    ) {}

    public static function fromOrganisationResult(OrganisationResult $organisationResult): self
    {
        return new self(
            id: Str::uuid()->toString(),
            organisationName: Str::title($organisationResult->entityName ?: $organisationResult->australianBusinessRegisterReport?->tradingName ?: ''),
            organisationType: $organisationResult->organisationType?->toDisplayName() ?: '-',
            abn: $organisationResult->abn
                ?: $organisationResult->australianBusinessRegisterReport?->abn
                ?: $organisationResult->asicReport?->abn
                ?: '-',
            acn: $organisationResult->organisationNumber
                ?: '-',
            state: $organisationResult->asicReport?->state?->full()
                ?: $organisationResult->state?->full()
                ?: '-',
        );
    }
}
