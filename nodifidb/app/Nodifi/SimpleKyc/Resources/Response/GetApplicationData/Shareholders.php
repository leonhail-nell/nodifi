<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class Shareholders extends DataTransferObject
{
    public string $name;

    public string $entityType;

    public string $cn;

    public string $address;

    public string $dateOfBirth;

    public string $classCode;

    public int $numberOfSharesHeld;

    public float $percentageInShareClass;

    public string $beneficiallyHeld;

    public string $paid;

    public string $document_num;

    public string $source;

    public function __construct(array $parameters)
    {
        $parameters['percentageInShareClass'] = (float) data_get($parameters, 'percentageInShareClass');

        parent::__construct($parameters);
    }
}
