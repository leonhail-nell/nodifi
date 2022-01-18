<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class OfficerRoles extends DataTransferObject
{
    public string $name;

    public string $officerRole;

    public string $residentialAddress;

    public string $dateOfBirth;

    public string $placeOfBirth;

    public string $appointedDate;

    public string $source;
}
