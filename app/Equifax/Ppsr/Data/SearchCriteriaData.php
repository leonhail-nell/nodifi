<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Data\Data;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Ppsr\Data\Mapper\DataCaseMapper;
use App\Equifax\Ppsr\Data\SearchCriteria\RegistrationNumberData;
use App\Equifax\Ppsr\Data\SearchCriteria\SearchCriteriaData as BaseSearchCriteriaData;
use App\Equifax\Ppsr\Data\SearchCriteria\SerialNumberData;
use App\Equifax\Requests\PpsrFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(DataCaseMapper::class)]
class SearchCriteriaData extends Data
{
    public function __construct(
        public string $customersRequestMessageId,
        public array $customersUserDefinedFields,
        public BaseSearchCriteriaData $searchCriteria,
    ) {
    }

    public static function fromPpsrFormRequest(PpsrFormRequest $request): self
    {
        return new self(
            customersRequestMessageId: $request->input('customersRequestMessageId'),
            customersUserDefinedFields: [],
            searchCriteria: match ($request->enum('searchMethod', SearchMethod::class)) {
                SearchMethod::RegistrationNumber => RegistrationNumberData::fromPpsrFormRequest($request),
                SearchMethod::SerialNumber => SerialNumberData::fromPpsrFormRequest($request)
            },
        );
    }
}
