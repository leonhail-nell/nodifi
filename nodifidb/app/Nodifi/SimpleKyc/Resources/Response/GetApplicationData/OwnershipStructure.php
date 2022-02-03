<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class OwnershipStructure extends DataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\IssuedCapital[]|null */
    public ?array $issuedCapital;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\Shareholders[]|null */
    public ?array $shareholders;

    public $partner;
}
