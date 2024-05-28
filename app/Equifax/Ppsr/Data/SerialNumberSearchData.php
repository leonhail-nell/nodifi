<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Data\Data;
use App\Equifax\Ppsr\Data\Mapper\VedaCaseMapper;
use App\Equifax\Requests\PpsrFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(VedaCaseMapper::class)]
class SerialNumberSearchData extends Data
{
    public function __construct(
        public string $validateVIN,
        public string $continueUponVINValidationFailureOrServiceNotAvailable,
        #[MapOutputName('data:SearchBySerialNumberRequestType')]
        public SearchCriteriaData $searchBySerialNumberRequestType,
        public string $searchCertificateRequired = 'true',
    ) {
    }

    public static function fromPpsrFormRequest(PpsrFormRequest $request): self
    {
        return new self(
            validateVIN: $request->boolean('validateVIN') ? 'true' : 'false',
            continueUponVINValidationFailureOrServiceNotAvailable: 'true',
            searchBySerialNumberRequestType: SearchCriteriaData::fromPpsrFormRequest($request),
            searchCertificateRequired: 'true'
        );
    }
}
