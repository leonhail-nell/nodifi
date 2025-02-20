<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Data\Data;
use App\Equifax\Enums\YesNo;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class OrganisationData extends Data
{
    public function __construct(
        public string $documentNumber,
        public ?Carbon $startDate,
        public ?Carbon $endDate,
        public string $name,
        public string $status,
        public string $class,
        public ?string $subClass,
        public ?Carbon $nameStartDate,
        public string $organisationType,
        public ?YesNo $disclosingEntity,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            documentNumber: Arr::get($array, '_attributes.document-number', ''),
            startDate: Carbon::make(Arr::get($array, 'ns7:start-date.ns7:date')),
            endDate: Carbon::make(Arr::get($array, 'ns7:end-date.ns7:date')),
            name: Arr::get($array, 'ns7:organisation-name', ''),
            status: Arr::get($array, 'ns7:organisation-status._attributes.description', ''),
            class: Arr::get($array, 'ns7:organisation-class._attributes.description', ''),
            subClass: Arr::get($array, 'ns7:organisation-subclass._attributes.description'),
            nameStartDate: Carbon::make(Arr::get($array, 'ns7:name-start-date.ns7:date')),
            organisationType: Arr::get($array, 'ns7:organisation-type._attributes.description', ''),
            disclosingEntity: YesNo::tryFromNull(Arr::get($array, 'ns7:disclosing-entity-indicator')),
        );
    }
}
