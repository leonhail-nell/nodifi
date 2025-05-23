<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\Data;

use App\Enums\AuState;
use App\Equifax\OrganisationIdentification\Enums\OrganisationNumberType;
use App\Equifax\OrganisationIdentification\Enums\OrganisationType;

final readonly class OrganisationResult
{
    public function __construct(
        public string $entityName,
        public ?OrganisationType $organisationType,
        public ?string $abn,
        public ?OrganisationNumberType $organisationNumberType,
        public ?string $organisationNumber,
        public ?AuState $state,
        public ?AustralianBusinessRegisterReport $australianBusinessRegisterReport,
        public ?AsicReport $asicReport,
    ) {}

    public static function fromArray(array $values): self
    {
        return new self(
            entityName: data_get($values, 'match-name', ''),
            organisationType: OrganisationType::tryFrom(data_get($values, 'organisation-type', '')),
            abn: data_get($values, 'australian-business-number'),
            organisationNumberType: OrganisationNumberType::tryFrom(data_get($values, 'organisation-number-heading', '')),
            organisationNumber: data_get($values, 'organisation-number'),
            state: AuState::tryFromNull(data_get($values, 'state')),
            australianBusinessRegisterReport: is_null(data_get($values, 'australian-business-register-report.ErrorMsg'))
                ? AustralianBusinessRegisterReport::fromArray(data_get($values, 'australian-business-register-report', []))
                : null,
            asicReport: is_null(data_get($values, 'asic-report.ErrorMsg'))
                ? AsicReport::fromArray(data_get($values, 'asic-report', []))
                : null,
        );
    }
}
