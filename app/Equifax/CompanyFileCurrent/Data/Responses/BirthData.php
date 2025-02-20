<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Equifax\Data\EquifaxResponseData;
use App\Equifax\Enums\State;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class BirthData extends EquifaxResponseData
{
    public function __construct(
        public ?Carbon $date,
        public string $locality,
        public ?State $state,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            date: Carbon::make(Arr::get($array, 'ns7:birth-date.ns7:date')),
            locality: Arr::get($array, 'ns7:locality', ''),
            state: State::tryFromNull(Arr::get($array, 'ns7:state-and-or-country', '')),
        );
    }
}
