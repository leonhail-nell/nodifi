<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Data\Data;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\DataLevel;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\PermissionTypeCode;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithoutValidation;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class EnquiryHeaderData extends Data
{
    public function __construct(
        public string $clientReference,
        public string $operatorId,
        public PermissionTypeCode $permissionTypeCode,
        public DataLevel $productDataLevelCode,
        #[WithoutValidation]
        public ScorecardIdData $requestedScores,
    ) {
    }

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties['permissionTypeCode'] = ConsentAndReport::fromCollection($properties->only('consentAndReport'))
            ->toCode(PermissionType::from($properties['permissionType']));
        $properties['productDataLevelCode'] = DataLevel::Comprehensive;
        $properties['requestedScores'] = ScorecardIdData::from($properties->only('scorecardId', 'consentAndReport', 'permissionType'));

        return $properties;
    }
}
