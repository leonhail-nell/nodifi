<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class ParentCompany extends DataTransferObject
{
    public string $OrganisationName;

    /** @var array|string|null */
    public $Town;

    public ?string $State;

    public string $Country;
}
