<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Shareholder extends FlexibleDataTransferObject
{
    public string $firstName;

    public string $middleName;

    public string $lastName;

    public string $nameUnstructured;

    public string $entityType;

    public string $cn;

    public ?Address $address;

    public string $dateOfBirth;

    public string $classCode;

    public ?string $numOfSharesHeld;

    public string $percentageInShareClass;

    public string $beneficiallyHeld;

    public string $paid;

    public ?string $docNumber;

    public string $source;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'cn' => (string) data_get($parameters, 'cn'),
            'percentageInShareClass' => (string) data_get($parameters, 'percentageInShareClass'),
            'address' => data_get($parameters, 'address') ?: null,
        ] + $parameters);
    }
}
