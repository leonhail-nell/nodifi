<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\DataTransferObject;

class ASICOfficerRoleDetails extends DataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ASICOfficerRole[] */
    public array $ASICOfficerRole;
}
