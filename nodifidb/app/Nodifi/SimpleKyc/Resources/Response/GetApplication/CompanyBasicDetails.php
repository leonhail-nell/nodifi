<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CompanyBasicDetails extends FlexibleDataTransferObject
{
    public string $OrganisationName;

    public string $DUNS;

    public ParentCompany $ParentCompany;

    public string $LineOfBusiness;
}
