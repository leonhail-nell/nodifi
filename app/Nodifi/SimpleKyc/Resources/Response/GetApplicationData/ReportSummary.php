<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ReportSummary extends FlexibleDataTransferObject
{
    use ParsesDates;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\Sources[] */
    public array $sources;

    public string $name;

    public ?CarbonInterface $dateOfBirth;

    public string $address;

    public string $placeOfBirth;

    public string $birthStateCountry;

    public $nameScreening;

    public $mediaCheck;

    public function __construct(array $parameters)
    {
        $parameters['dateOfBirth'] = $this->parseDate(data_get($parameters, 'dateOfBirth'));

        parent::__construct($parameters);
    }
}
