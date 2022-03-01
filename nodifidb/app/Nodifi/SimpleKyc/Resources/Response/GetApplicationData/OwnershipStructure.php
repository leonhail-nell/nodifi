<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OwnershipStructure extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\IssuedCapital[]|null */
    public ?array $issuedCapital;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\Shareholders[]|null */
    public ?array $shareholders;

    public $partner;
}
