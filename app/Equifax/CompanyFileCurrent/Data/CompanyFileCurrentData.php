<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data;

use App\Data\Data;
use App\Equifax\CompanyFileCurrent\Mapper\CompanyFileCurrentCaseMapper;
use App\Equifax\CompanyFileCurrent\Requests\CompanyFileCurrentFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(CompanyFileCurrentCaseMapper::class)]
class CompanyFileCurrentData extends Data
{
    public function __construct(
        public RequestData $request,
    ) {}

    public static function fromRequest(CompanyFileCurrentFormRequest $request): self
    {
        return new self(
            request: RequestData::fromRequest($request),
        );
    }
}
