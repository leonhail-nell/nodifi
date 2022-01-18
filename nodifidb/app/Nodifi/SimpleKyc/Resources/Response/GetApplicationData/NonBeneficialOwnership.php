<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class NonBeneficialOwnership extends DataTransferObject
{
    public string $name;

    public string $entityType;

    public string $ownershipPercentage;

    public string $address;

    public string $country;

    public string $pcn;

    public string $id;

    public string $abn;

    public string $acn;

    public string $other;
}
