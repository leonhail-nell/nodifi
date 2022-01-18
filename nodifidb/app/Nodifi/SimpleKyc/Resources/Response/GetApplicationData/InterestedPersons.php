<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class InterestedPersons extends DataTransferObject
{
    public string $name;

    public string $roles;

    public string $ownership;

    public string $dob;

    public string $address;

    public string $country;

    public string $signatory;

    public string $idVerification;

    public string $proofOfAddress;

    public string $pepAndSanctions;

    public string $pcn;

    public int $id;
}
