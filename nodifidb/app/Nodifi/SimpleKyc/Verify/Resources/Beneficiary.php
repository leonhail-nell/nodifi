<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Beneficiary extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $firstName;

    public string $middleName;

    public string $lastName;

    public string $nameUnstructured;

    public string $type;

    public string $entityType;

    public string $companyNumber;

    public Address $address;

    public CarbonInterface $dateOfBirth;

    public string $numberofSharesUnitsHeld;

    public string $percentageSharesUnits;

    public string $source;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'dateOfBirth' => $this->parseDate(data_get($parameters, 'dateOfBirth'), 'd-m-Y'),
        ] + $parameters);
    }
}
