<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Data\Data;
use App\Equifax\Enums\State;
use Illuminate\Support\Arr;

class CourtDetailData extends Data
{
    public function __construct(
        public string $description,
        public ?State $state,
        public string $applicationNumber,
        public string $applicationYear,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            description: Arr::get($array, 'ns7:court-type._attributes.description', ''),
            state: State::tryFromNull(Arr::get($array, 'ns7:court-state._value')),
            applicationNumber: Arr::get($array, 'ns7:application-number', ''),
            applicationYear: Arr::get($array, 'ns7:application-year', ''),
        );
    }
}
