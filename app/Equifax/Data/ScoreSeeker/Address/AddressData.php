<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\Address;

use App\Data\Data;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\CountryCode;
use App\Equifax\Enums\FormRequest\CountryCodeType;
use App\Equifax\Enums\State;
use App\Equifax\Enums\StreetType;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\Hidden;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class AddressData extends Data
{
    public function __construct(
        #[Hidden]
        public AddressType $type,
        public ?string $unitNumber,
        public ?string $streetNumber,
        public string $streetName,
        public ?StreetType $streetType,
        public string $suburb,
        public State $state,
        public ?string $postcode,
        public CountryCode $countryCode,
    ) {
        if (blank($unitNumber)) {
            $this->unitNumber = null;
        }

        if (blank($postcode)) {
            $this->postcode = null;
        }
    }

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties['countryCode'] = CountryCodeType::from($properties->get('countryCode'))->toCode();
        $properties['streetType'] = StreetType::tryFrom($properties->get('streetType') ?? '');

        return $properties;
    }

    public function with(): array
    {
        return [
            '_attributes' => ['type' => $this->type->value],
        ];
    }
}
