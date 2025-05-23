<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\Data;

use App\Enums\AuState;
use App\Equifax\OrganisationIdentification\Enums\AsicJurisdiction;
use App\Equifax\OrganisationIdentification\Enums\AsicStatus;
use App\Equifax\OrganisationIdentification\Enums\AsicType;
use App\Equifax\OrganisationIdentification\Enums\OrganisationNumberType;
use Carbon\CarbonImmutable;

final readonly class AsicReport
{
    public function __construct(
        public ?string $name,
        public ?string $abn,
        public ?string $organisationNumber,
        public ?OrganisationNumberType $organisationNumberType,
        public ?string $businessRegistrationNumber,
        public ?string $interestNumber,
        public ?string $undertakingName,
        public ?AsicType $type,
        public ?AsicStatus $status,
        public ?AsicJurisdiction $jurisdiction,
        public ?string $locality,
        public ?AuState $state,
        public ?string $postcode,
        public ?CarbonImmutable $registrationDate,
    ) {}

    public static function fromArray(array $values): self
    {
        return new self(
            name: data_get($values, 'asic-name'),
            abn: data_get($values, 'asic-a-b-n'),
            organisationNumber: data_get($values, 'asic-organisation-number'),
            organisationNumberType: OrganisationNumberType::tryFrom(data_get($values, 'asic-organisation-number-heading') ?: ''),
            businessRegistrationNumber: data_get($values, 'asic-business-registration-number'),
            interestNumber: data_get($values, 'asic-prescribed-interest-number'),
            undertakingName: data_get($values, 'asic-undertaking-name'),
            type: AsicType::tryFromName(data_get($values, 'asic-type') ?: ''),
            registrationDate: filled($date = data_get($values, 'asic-business-registration-date'))
                ? CarbonImmutable::createFromFormat('Y-m-d', $date)
                : null,
            status: AsicStatus::tryFromName(data_get($values, 'asic-status') ?: ''),
            jurisdiction: AsicJurisdiction::tryFrom(data_get($values, 'asic-jurisdiction') ?: ''),
            locality: data_get($values, 'locality'),
            state: AuState::tryFromNull(data_get($values, 'asic-state') ?: data_get($values, 'asic-address-state')),
            postcode: data_get($values, 'asic-postcode')
        );
    }
}
