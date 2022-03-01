<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Shareholders extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $name;

    public string $entityType;

    public string $cn;

    public string $address;

    public ?CarbonInterface $dateOfBirth;

    public string $classCode;

    public int $numberOfSharesHeld;

    public float $percentageInShareClass;

    public string $beneficiallyHeld;

    public string $paid;

    public string $document_num;

    public string $source;

    public function __construct(array $parameters)
    {
        $parameters['dateOfBirth'] = $this->parseDate(data_get($parameters, 'dateOfBirth'));
        $parameters['percentageInShareClass'] = (float) data_get($parameters, 'percentageInShareClass');

        parent::__construct($parameters);
    }
}
