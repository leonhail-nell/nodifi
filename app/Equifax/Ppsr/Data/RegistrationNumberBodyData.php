<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Data\Data;
use App\Equifax\Ppsr\Data\Mapper\ShortVedaCaseMapper;
use App\Equifax\Requests\PpsrFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(ShortVedaCaseMapper::class)]
class RegistrationNumberBodyData extends Data
{
    public function __construct(
        public RegistrationNumberSearchData $registrationNumberSearchRequest,
    ) {
    }

    public static function fromPpsrFormRequest(PpsrFormRequest $request): self
    {
        return new self(
            registrationNumberSearchRequest: RegistrationNumberSearchData::fromPpsrFormRequest($request)
        );
    }
}
