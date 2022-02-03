<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class FlagsToInvestigate extends DataTransferObject
{
    public string $colour;

    public string $entity;

    public string $flagDetail;
}
