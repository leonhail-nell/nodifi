<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Data\Data;
use App\Equifax\Requests\PpsrFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

class RegistrationNumberSearchData extends Data
{
    public function __construct(
        #[MapOutputName('data:SearchByRegistrationNumberRequestType')]
        public SearchCriteriaData $searchByRegistrationNumberRequestType,
        #[MapOutputName('veda:searchCertificateRequired')]
        public string $searchCertificateRequired = 'true',
    ) {
    }

    public static function fromPpsrFormRequest(PpsrFormRequest $request): self
    {
        return new self(
            searchByRegistrationNumberRequestType: SearchCriteriaData::fromPpsrFormRequest($request),
        );
    }
}
