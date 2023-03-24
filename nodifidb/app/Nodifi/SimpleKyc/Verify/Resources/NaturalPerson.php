<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NaturalPerson extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $firstName;

    public string $middleName;

    public string $lastName;

    public string $nameUnstructured;

    public ?CarbonInterface $dob;

    public Address $address;

    public string $country;

    public string $totalPercentage;

    public string $boPercentage;

    public string $nonBeneficialOwnership;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'dob' => $this->parseDate(data_get($parameters, 'dob')),
        ] + $parameters);
    }
}
