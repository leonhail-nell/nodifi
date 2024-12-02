<?php

declare(strict_types=1);

namespace App\Equifax\BeneficialOwner\Data;

use App\Data\Data;
use App\Equifax\BeneficialOwner\Mapper\BeneficialOwnerCaseMapper;
use App\Equifax\BeneficialOwner\Requests\BeneficialOwnerFormRequest;
use Illuminate\Support\Str;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(BeneficialOwnerCaseMapper::class)]
class RequestData extends Data
{
    public function __construct(
        public string $organisationNumber,
    ) {}

    public static function fromRequest(BeneficialOwnerFormRequest $request): self
    {
        return new self(
            organisationNumber: Str::of($request->input('acn'))->replace(' ', '')->toString()
        );
    }
}
