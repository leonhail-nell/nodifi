<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Data\Data;
use Illuminate\Support\Arr;

class OfficerOrganisationData extends Data
{
    public function __construct(
        public string $number,
        public string $numberHeading,
        public string $officerName,
        public string $memberName,
        public string $australianBusinessNumber,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            number: Arr::get($array, 'ns7:organisation-number', ''),
            numberHeading: Arr::get($array, 'ns7:organisation-number-heading._attributes.description', ''),
            officerName: Arr::get($array, 'ns7:officer-name', ''),
            memberName: Arr::get($array, 'ns7:member-name', ''),
            australianBusinessNumber: Arr::get($array, 'ns7:australian-business-number', ''),
        );
    }
}
