<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NaturalPeople extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $name;

    public ?CarbonInterface $dob;

    public string $address;

    public string $country;

    public string $totalPercentage;

    public string $boPercentage;

    public string $nonBeneficialOwnership;

    public function __construct(array $parameters)
    {
        $parameters['dob'] = $this->parseDate(data_get($parameters, 'dob'));

        parent::__construct($parameters);
    }
}
