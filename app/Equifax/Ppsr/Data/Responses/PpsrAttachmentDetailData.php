<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data\Responses;

use App\Data\Data;
use Illuminate\Support\Arr;
use Spatie\LaravelData\DataCollection;

class PpsrAttachmentDetailData extends Data
{
    public function __construct(
        public string $restrictionDetail,
    ) {
    }

    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Equifax\Ppsr\Data\Responses\RestrictionDetailData>
     */
    public static function fromArray(?array $resultDetails): DataCollection
    {
        $details = Arr::get($resultDetails, 'ns5:ResultDetail') ?: [];

        return static::collection(collect($details)->filter()->map(function (array $resultDetail) {
            return new static(
                restrictionDetail: static::resolveRestrictionDetail($resultDetail),
            );
        })->values());
    }

    private static function resolveRestrictionDetail(array $resultDetail): string
    {
        return Arr::get($resultDetail, 'ns5:RestrictionDetail')
            ? Arr::get($resultDetail, 'ns5:RestrictionDetail.ns5:RestrictedAccessDetail.ns5:RestrictedAccessReasonDescription')
            : '';
    }
}
