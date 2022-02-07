<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\RecentDocument;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AdditionalDescription extends FlexibleDataTransferObject
{
    public string $subformCode;

    public string $subformDescription;
}
