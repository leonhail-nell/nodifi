<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data\Responses;

use App\Data\Data;
use Illuminate\Support\Arr;
use Spatie\LaravelData\DataCollection;

class PpsrRegistrationData extends Data
{
    public function __construct(
        public string $registrationNumber,
        public string $restrictionDetail,
    ) {}

    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Equifax\Ppsr\Data\Responses\RestrictionDetailData>
     */
    public static function fromArray(?array $resultDetails): DataCollection
    {
        $details = Arr::wrap(Arr::get($resultDetails, 'ns5:ResultDetail'));

        if ((array_keys($details)[0] ?? null) !== 0) {
            $details = [$details];
        }

        return static::collect(collect($details)->filter()->map(function (array $resultDetail) {
            return new static(
                registrationNumber: Arr::get($resultDetail, 'ns5:RegistrationDetail.ns5:RegistrationNumber') ?: '',
                restrictionDetail: Arr::get($resultDetail, 'ns5:RestrictionDetail.ns5:RestrictedAccessDetail.ns5:RestrictedAccessReasonDescription') ?: '',
            );
        })->values(), DataCollection::class);
    }
}
