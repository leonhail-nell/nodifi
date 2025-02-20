<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Data\Data;
use App\Equifax\Enums\YesNo;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class AnnualReturnData extends Data
{
    public function __construct(
        public string $annualReturnYear,
        public YesNo $outstanding,
        public ?Carbon $returnDueDate,
        public ?Carbon $extendedReturnDueDate,
        public ?Carbon $agmDueDate,
        public ?Carbon $extendedAgmDueDate,
        public ?Carbon $agmHeldDate,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            annualReturnYear: Arr::get($array, 'ns7:annual-return-year', ''),
            outstanding: YesNo::from(Arr::get($array, 'ns7:outstanding', 'N')),
            returnDueDate: Carbon::make(Arr::get($array, 'ns7:return-due-date.ns7:date')),
            extendedReturnDueDate: Carbon::make(Arr::get($array, 'ns7:extended-return-due-date.ns7:date')),
            agmDueDate: Carbon::make(Arr::get($array, 'ns7:agm-due-date.ns7:date')),
            extendedAgmDueDate: Carbon::make(Arr::get($array, 'ns7:extended-agm-due-date.ns7:date')),
            agmHeldDate: Carbon::make(Arr::get($array, 'ns7:agm-held-date.ns7:date')),
        );
    }
}
