<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class InterestedPersons extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $name;

    public string $roles;

    public string $ownership;

    public ?CarbonInterface $dob;

    public string $address;

    public string $country;

    public string $signatory;

    public string $idVerification;

    public string $proofOfAddress;

    public string $pepAndSanctions;

    public string $pcn;

    public int $id;

    public function __construct(array $parameters)
    {
        $parameters['dob'] = $this->parseDate(data_get($parameters, 'dob'));

        parent::__construct($parameters);
    }
}
