<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ParentCompany;
use Spatie\DataTransferObject\DataTransferObject;

class CompanyBasicDetails extends DataTransferObject
{
    public string $OrganisationName;

    public string $DUNS;

    public ?ParentCompany $ParentCompany;

    public string $LineOfBusiness;
}
