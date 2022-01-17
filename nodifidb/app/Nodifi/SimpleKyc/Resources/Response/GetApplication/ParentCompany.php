<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class ParentCompany extends DataTransferObject
{
    public string $OrganisationName;

    public string $Country;
}
