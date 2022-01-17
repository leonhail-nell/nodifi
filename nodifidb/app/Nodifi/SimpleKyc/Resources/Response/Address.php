<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use DateTime;
use Spatie\DataTransferObject\DataTransferObject;

class Address extends DataTransferObject
{
    use ParsesDates;

    public string $type;

    public array $lines;

    public ?string $unit;

    public ?string $number;

    public ?string $street;

    public ?string $neighbourhood;

    public string $city;

    public string $postalCode;

    public string $state;

    public string $country;

    public string $country_name;

    public ?string $pafId;

    public ?DateTime $startDate;

    public ?DateTime $endDate;

    public ?string $coords;

    public ?string $careOf;

    public bool $main;

    public bool $formatted;

    public string $unformattedAddress;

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

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Raw[] */
    public array $raw;

    public ?bool $modified;

    public function __construct(array $parameters)
    {
        $parameters['startDate'] = $this->parseDate(data_get($parameters, 'startDate'));
        $parameters['endDate'] = $this->parseDate(data_get($parameters, 'endDate'));

        parent::__construct($parameters);
    }
}
