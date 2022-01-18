<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class NaturalPeople extends DataTransferObject
{
    public string $name;

    public string $dob;

    public string $address;

    public string $country;

    public string $totalPercentage;

    public string $boPercentage;

    public string $nonBeneficialOwnership;
}
