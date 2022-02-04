<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\RecentDocument;

use Spatie\DataTransferObject\DataTransferObject;

class AdditionalDescription extends DataTransferObject
{
    public string $subformCode;

    public string $subformDescription;
}
