<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ParentCompany extends FlexibleDataTransferObject
{
    public string $OrganisationName;

    /** @var array|string|null */
    public $Town;

    public ?string $State;

    public string $Country;
}
