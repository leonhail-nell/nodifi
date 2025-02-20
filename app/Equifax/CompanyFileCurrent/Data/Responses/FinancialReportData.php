<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Data\Data;
use App\Equifax\Enums\YesNo;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class FinancialReportData extends Data
{
    public function __construct(
        public ?Carbon $balancedDate,
        public ?Carbon $reportDueDate,
        public ?Carbon $agmDueDate,
        public ?Carbon $extendedAgmDueDate,
        public ?Carbon $agmHeldDate,
        public YesNo $outstanding,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            balancedDate: Carbon::make(Arr::get($array, 'ns7:balance-date.ns7:date')),
            reportDueDate: Carbon::make(Arr::get($array, 'ns7:report-due-date.ns7:date')),
            agmDueDate: Carbon::make(Arr::get($array, 'ns7:agm-due-date.ns7:date')),
            extendedAgmDueDate: Carbon::make(Arr::get($array, 'ns7:agm-due-date.ns7:date')),
            agmHeldDate: Carbon::make(Arr::get($array, 'ns7:agm-held-date.ns7:date')),
            outstanding: YesNo::from(Arr::get($array, 'ns7:outstanding')),
        );
    }
}
