<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use League\ISO3166\ISO3166;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Address extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $type;

    /** @var string[] */
    public array $lines;

    public ?string $unit;

    public ?string $number;

    public ?string $street;

    public ?string $neighbourhood;

    public ?string $city;

    public ?string $postalCode;

    public ?string $state;

    public ?string $country;

    public ?string $countryName;

    public ?string $pafId;

    public ?CarbonImmutable $startDate;

    public ?CarbonImmutable $endDate;

    public ?LatLng $coords;

    public ?string $careOf;

    public bool $main;

    public bool $formatted;

    public ?string $unformattedAddress;

    public ?string $poBox;

    public ?string $level;

    public ?string $stairCase;

    public ?string $entrance;

    public ?string $suburb;

    public ?string $cityDistrict;

    public ?string $island;

    public ?string $house;

    public ?string $stateDistrict;

    public ?string $countryRegion;

    public ?string $sourceApi;

    public ?string $sourceRole;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Raw[] */
    public array $raw;

    public ?bool $modified;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'countryName' => Str::of(data_get($parameters, 'countryName'))->toCountryCode(ISO3166::KEY_ALPHA2)->toString(),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate'), 'd-m-Y'),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate'), 'd-m-Y'),
        ] + $parameters);
    }

    public function sanitisedStreetNumber(): string
    {
        return Str::of($this->number)
            ->squish()
            ->substr(0, 40)
            ->upper()
            ->toString();
    }

    public function sanitisedStreetName(): string
    {
        return Str::of($this->street)
            ->squish()
            ->beforeLast(' ')
            ->substr(0, 256)
            ->title()
            ->toString();
    }

    public function sanitisedStreetType(): string
    {
        return Str::of($this->street)
            ->squish()
            ->afterLast(' ')
            ->substr(0, 40)
            ->title()
            ->toString();
    }

    public function sanitisedSuburb(): string
    {
        return Str::of($this->suburb)
            ->trim()
            ->whenEmpty(fn () => Str::of($this->city))
            ->squish()
            ->substr(0, 256)
            ->title()
            ->toString();
    }

    public function sanitisedState(): string
    {
        return Str::of($this->state)
            ->squish()
            ->substr(0, 256)
            ->upper()
            ->toString();
    }

    public function sanitisedPostcode(): string
    {
        return Str::of($this->postalCode)
            ->squish()
            ->substr(0, 20)
            ->upper()
            ->toString();
    }
}
