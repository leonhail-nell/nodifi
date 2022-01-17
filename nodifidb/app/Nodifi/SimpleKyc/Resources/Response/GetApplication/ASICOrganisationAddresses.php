<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class ASICOrganisationAddresses extends DataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ASICOrganisationAddress[] */
    public array $ASICOrganisationAddress;
}
