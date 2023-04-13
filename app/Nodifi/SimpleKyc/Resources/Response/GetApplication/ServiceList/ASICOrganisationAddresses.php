<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ASICOrganisationAddresses extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\ASICAddress[] */
    public array $ASICOrganisationAddress;
}
