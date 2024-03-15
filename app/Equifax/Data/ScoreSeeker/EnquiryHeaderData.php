<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker;

use App\Data\Data;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Enums\DataLevel;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\PermissionTypeCode;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class EnquiryHeaderData extends Data
{
    public function __construct(
        public string $clientReference,
        #[MapInputName('userId')]
        public string $operatorId,
        #[MapInputName('username')]
        public string $operatorName,
        public PermissionTypeCode $permissionTypeCode,
        public DataLevel $productDataLevelCode = DataLevel::Comprehensive,
    ) {
    }

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties['permissionTypeCode'] = PermissionType::from($properties['permissionType'])->toCode();
        $properties['clientReference'] = 'my-ref-001';

        return $properties;
    }
}
