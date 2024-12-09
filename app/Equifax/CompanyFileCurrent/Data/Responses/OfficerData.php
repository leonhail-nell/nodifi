<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Equifax\Data\EquifaxResponseData;
use App\Equifax\Enums\YesNo;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class OfficerData extends EquifaxResponseData
{
    public function __construct(
        public string $type,
        public string $role,
        public ?YesNo $jointHolder,
        public ?Carbon $appointmentDate,
        public string $name,
        public ?Carbon $birthDate,
        public ?string $birthPlace,
        public ?AddressData $address,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            type: Arr::get($array, '_attributes.detail-type', ''),
            role: Arr::get($array, 'ns7:role._attributes.description', ''),
            jointHolder: YesNo::tryFromNull(Arr::get($array, 'ns7:joint-holder')),
            appointmentDate: Carbon::make(Arr::get($array, 'ns7:appointment-date.ns7:date')),
            name: vsprintf('%s %s %s', [
                Arr::get($array, 'ns7:individual.ns7:name.ns7:first-given-name'),
                Arr::get($array, 'ns7:individual.ns7:name.ns7:second-given-name'),
                Arr::get($array, 'ns7:individual.ns7:name.ns7:family-name'),
            ]),
            birthDate: Carbon::make(Arr::get($array, 'ns7:individual.ns7:birth-details.ns7:birth-date.ns7:date')),
            birthPlace: Arr::get($array, 'ns7:individual.ns7:birth-details.ns7:locality'),
            address: AddressData::fromArray($array),
        );
    }
}
