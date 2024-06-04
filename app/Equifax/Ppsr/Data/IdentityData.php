<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use App\Data\Data;
use App\Equifax\Ppsr\Data\Mapper\ShortVedaCaseMapper;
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
}
