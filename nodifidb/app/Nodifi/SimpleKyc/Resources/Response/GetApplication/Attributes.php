<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Attributes extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $source;

    public ?CarbonInterface $GST;

    public ?string $CompanyType;

    public ?string $CompanyClass;

    public ?string $CompanySubClass;

    public ?string $industries_line_of_business;

    public ?IndustriesSicCode $industries_sic_code;

    public ?string $type_non_profit;

    public ?string $ownership_types;

    public ?string $ownership_calculation;

    public function __construct(array $parameters)
    {
        $parameters['GST'] = $this->parseDate(data_get($parameters, 'GST'));

        parent::__construct($parameters);
    }
}
