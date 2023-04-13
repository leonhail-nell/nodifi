<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use App\Nodifi\SimpleKyc\Resources\Response\EntityName;

class MainBusinessPhysicalAddress extends EntityName
{
    public string $stateCode;

    public string $postcode;
}
