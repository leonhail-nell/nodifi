<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Data\Data;
use App\Equifax\Enums\State;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class CompanyData extends Data
{
    public function __construct(
        public string $name,
        public string $number,
        public ?State $state,
        public ?string $placeOfRegistration,
        public ?Carbon $registrationDate,
        public ?Carbon $reviewDate,
        public string $governanceType,
        public string $previousStateNumber,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            name: Arr::get($array, 'ns7:organisation-name', ''),
            number: Arr::get($array, 'ns7:organisation-number', ''),
            state: State::tryFromNull(Arr::get($array, 'ns7:state-of-registration._value')),
            placeOfRegistration: Arr::get($array, 'ns7:place-of-registration'),
            registrationDate: Carbon::make(Arr::get($array, 'ns7:registration-date.ns7:date')),
            reviewDate: Carbon::make(Arr::get($array, 'ns7:review-date.ns7:date')),
            governanceType: Arr::get($array, 'ns7:governance-type._attributes.description', ''),
            previousStateNumber: Arr::get($array, 'ns7:previous-state-number', ''),
        );
    }
}
