<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Address extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $type;

    /** @var null|array */
    public $addressLine;

    public ?string $iso3166CountryCode;

    /** @var null|array */
    public $lines;

    public ?string $unit;

    public ?string $number;

    public ?string $street;

    public ?string $neighbourhood;

    public ?string $city;

    public ?string $locality;

    public ?string $postalCode;

    public ?string $postCode;

    public ?string $state;

    public ?string $country;

    public ?string $country_name;

    public ?string $pafId;

    public ?CarbonInterface $startDate;

    public ?CarbonInterface $endDate;

    public ?string $coords;

    public ?string $careOf;

    public ?bool $main;

    public ?bool $formatted;

    public ?string $unformattedAddress;

    public ?string $po_box;

    public ?string $level;

    public ?string $staircase;

    public ?string $entrance;

    public ?string $suburb;

    public ?string $cityDistrict;

    public ?string $island;

    public ?string $house;

    public ?string $stateDistrict;

    public ?string $countryRegion;

    public ?string $sourceApi;

    public ?string $sourceRole;

    /** @var null|\App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Raw[] */
    public ?array $raw;

    public ?bool $modified;

    public function __construct(array $parameters)
    {
        $parameters['startDate'] = $this->parseDate(data_get($parameters, 'startDate'));
        $parameters['endDate'] = $this->parseDate(data_get($parameters, 'endDate'));

        parent::__construct($parameters);
    }
}
