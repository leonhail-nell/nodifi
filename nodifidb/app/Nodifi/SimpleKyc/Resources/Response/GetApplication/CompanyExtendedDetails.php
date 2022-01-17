<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class CompanyExtendedDetails extends DataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\SICCode[] */
    public array $SICCode;
}
