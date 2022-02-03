<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\DataTransferObject;

class ASICOrganisationAddresses extends DataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\ASICAddress[] */
    public array $ASICOrganisationAddress;
}
