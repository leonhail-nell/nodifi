<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\Address;

use App\Data\Data;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\CountryCode;
use Spatie\LaravelData\Attributes\Hidden;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class AddressData extends Data
{
    public function __construct(
        #[Hidden]
        public AddressType $type,
        public string $unitNumber,
        public string $streetNumber,
        public string $streetName,
        public string $streetType,
        public string $suburb,
        public string $state,
        public string $postcode,
        public CountryCode $countryCode,
    ) {
    }

    public function with(): array
    {
        return [
            '_attributes' => ['type' => $this->type->value],
        ];
    }
}
