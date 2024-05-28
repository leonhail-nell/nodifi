<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data\SearchCriteria;

use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Ppsr\Data\Mapper\DataCaseMapper;
use App\Equifax\Requests\PpsrFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(DataCaseMapper::class)]
class SerialNumberData extends SearchCriteriaData
{
    public function __construct(
        public string $includeArchived,
        public string $includeCurrent,
        public string $includeExpired,
        public string $includeRemoved,
        public string $serialNumber,
        public SerialNumberType $serialNumberType,
    ) {
    }

    public static function fromPpsrFormRequest(PpsrFormRequest $request): self
    {
        return new self(
            includeArchived: 'false',
            includeCurrent: 'true',
            includeExpired: 'false',
            includeRemoved: 'false',
            serialNumber: $request->input('searchTerm'),
            serialNumberType: SerialNumberType::from($request->input('numberType')),
        );
    }
}
