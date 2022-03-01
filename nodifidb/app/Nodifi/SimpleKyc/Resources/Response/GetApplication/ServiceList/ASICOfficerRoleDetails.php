<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ASICOfficerRoleDetails extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ASICOfficerRole[] */
    public array $ASICOfficerRole;
}
