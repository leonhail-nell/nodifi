<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Data\Data;
use App\Equifax\Ppsr\Data\Mapper\ShortVedaCaseMapper;
use App\Equifax\Requests\PpsrFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(ShortVedaCaseMapper::class)]
class IdentityData extends Data
{
    public function __construct(
        public string $clientReference,
        public string $clientCode,
        public string $businessUnitCode,
        public string $securityCode,
        public int $version = 1,
    ) {
    }

    public static function fromPpsrFormRequest(PpsrFormRequest $request): self
    {
        return new self(
            clientReference: $request->input('clientReference'),
            clientCode: $request->input('clientCode'),
            businessUnitCode: $request->input('businessUnitCode'),
            securityCode: $request->input('securityCode'),
        );
    }
}
