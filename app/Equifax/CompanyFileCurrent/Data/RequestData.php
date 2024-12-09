<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data;

use App\Data\Data;
use App\Equifax\CompanyFileCurrent\Mapper\CompanyFileCurrentCaseMapper;
use App\Equifax\CompanyFileCurrent\Requests\CompanyFileCurrentFormRequest;
use Illuminate\Support\Str;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(CompanyFileCurrentCaseMapper::class)]
class RequestData extends Data
{
    public function __construct(
        public string $organisationNumber,
    ) {}

    public static function fromRequest(CompanyFileCurrentFormRequest $request): self
    {
        return new self(
            organisationNumber: Str::of($request->input('acn'))->replace(' ', '')->toString()
        );
    }
}
