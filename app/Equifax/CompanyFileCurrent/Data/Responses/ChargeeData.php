<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Data\Data;
use App\Equifax\CompanyFileCurrent\Enums\OfficerType;
use Illuminate\Support\Arr;

class ChargeeData extends Data
{
    public function __construct(
        public OfficerType $type,
        public string $chargeeName,
        public ?BirthData $birthDetails,
        public string $organisationNumber,
        public string $organisationNumberHeading,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            type: Arr::exists($array, 'ns7:individual') ? OfficerType::Individual : OfficerType::Organisation,
            chargeeName: Arr::exists($array, 'ns7:individual') ? vsprintf('%s %s %s', [
                Arr::get($array, 'ns7:individual.ns7:chargee-name.ns7:first-given-name'),
                Arr::get($array, 'ns7:individual.ns7:chargee-name.ns7:second-given-name'),
                Arr::get($array, 'ns7:individual.ns7:chargee-name.ns7:family-name'),
            ]) : Arr::get($array, 'ns7:organisation.ns7:chargee-name', ''),
            birthDetails: BirthData::fromArray(Arr::get($array, 'ns7:individual.ns7:chargee-birth-details') ?: []),
            organisationNumber: Arr::get($array, 'ns7:organisation.ns7:organisation-number', ''),
            organisationNumberHeading: Arr::get($array, 'ns7:organisation.ns7:organisation-number-heading._attributes.description', ''),
        );
    }
}
