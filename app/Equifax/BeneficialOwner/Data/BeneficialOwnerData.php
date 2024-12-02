<?php

declare(strict_types=1);

namespace App\Equifax\BeneficialOwner\Data;

use App\Data\Data;
use App\Equifax\BeneficialOwner\Mapper\BeneficialOwnerCaseMapper;
use App\Equifax\BeneficialOwner\Requests\BeneficialOwnerFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(BeneficialOwnerCaseMapper::class)]
class BeneficialOwnerData extends Data
{
    public function __construct(
        public RequestData $request,
    ) {}

    public static function fromRequest(BeneficialOwnerFormRequest $request): self
    {
        return new self(
            request: RequestData::fromRequest($request),
        );
    }
}
