<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FlagsToInvestigate extends FlexibleDataTransferObject
{
    public string $colour;

    public string $entity;

    public string $flagDetail;
}
