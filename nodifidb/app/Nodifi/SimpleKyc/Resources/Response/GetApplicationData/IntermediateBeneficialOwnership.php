<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class IntermediateBeneficialOwnership extends FlexibleDataTransferObject
{
    public string $name;

    public string $entityType;

    public string $roles;

    public string $ownershipPercentage;

    public string $address;

    public string $country;

    public string $pepAndSanctions;

    public string $pcn;

    public int $id;

    public string $abn;

    public string $acn;

    public string $other;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\Sources[] */
    public array $sources;

    public $nameScreening;

    public $mediaCheck;
}
