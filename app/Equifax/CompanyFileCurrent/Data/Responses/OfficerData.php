<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Data\Data;
use App\Equifax\CompanyFileCurrent\Enums\OfficerType;
use App\Equifax\Enums\YesNo;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class OfficerData extends Data
{
    public function __construct(
        public OfficerType $type,
        public string $role,
        public ?YesNo $jointHolder,
        public ?Carbon $appointmentDate,
        public string $name,
        public string $familyName,
        public BirthData $birthDetail,
        public ?AddressData $address,
        public ?Carbon $ceaseDate,
        public ?OfficerOrganisationData $organisation,
        public CourtDetailData $courtdetail,
        public YesNo $hasCessationDocuments,
        public string $class,
        public string $numberHeld,
        public YesNo $beneficiallyOwned,
    ) {}

    public static function fromArray(array $array, array $shares = []): self
    {
        return new self(
            type: Arr::exists($array, 'ns7:individual') ? OfficerType::Individual : OfficerType::Organisation,
            role: Arr::get($array, 'ns7:role._attributes.description', ''),
            jointHolder: YesNo::tryFromNull(Arr::get($array, 'ns7:joint-holder')),
            appointmentDate: Carbon::make(Arr::get($array, 'ns7:appointment-date.ns7:date')),
            name: vsprintf('%s %s %s', [
                Arr::get($array, 'ns7:individual.ns7:name.ns7:first-given-name'),
                Arr::get($array, 'ns7:individual.ns7:name.ns7:second-given-name'),
                Arr::get($array, 'ns7:individual.ns7:name.ns7:family-name'),
            ]),
            familyName: Arr::get($array, 'ns7:individual.ns7:name.ns7:family-name', ''),
            birthDetail: BirthData::fromArray(Arr::get($array, 'ns7:individual.ns7:birth-details') ?: []),
            address: Arr::get($array, 'ns7:address') ? AddressData::fromArray($array, 'ns7') : null,
            ceaseDate: Carbon::make(Arr::get($array, 'ns7:cease-date.ns7:date')),
            organisation: OfficerOrganisationData::fromArray(Arr::get($array, 'ns7:organisation', [])),
            courtdetail: CourtDetailData::fromArray(Arr::get($array, 'ns7:court-details') ?: []),
            hasCessationDocuments: filled(Arr::get($array, 'ns7:director-cessation-documents') ?: []) ? YesNo::Yes : YesNo::No,
            class: Arr::get($shares, 'ns7:class-code', ''),
            numberHeld: Arr::get($shares, 'ns7:number-held', ''),
            beneficiallyOwned: YesNo::from(Arr::get($shares, 'ns7:beneficially-owned') ?: 'N'),
        );
    }
}
