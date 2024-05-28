<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data\SearchCriteria;

use App\Equifax\Ppsr\Data\Mapper\DataCaseMapper;
use App\Equifax\Requests\PpsrFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(DataCaseMapper::class)]
class RegistrationNumberData extends SearchCriteriaData
{
    public function __construct(
        public string $registrationNumber,
    ) {
    }

    public static function fromPpsrFormRequest(PpsrFormRequest $request): self
    {
        return new self(
            registrationNumber: $request->input('searchTerm'),
        );
    }
}
