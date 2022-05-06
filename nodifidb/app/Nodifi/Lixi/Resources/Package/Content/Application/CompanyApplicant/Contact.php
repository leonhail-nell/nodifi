<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Resources\OfficeFax;
use App\Nodifi\Lixi\Resources\OfficePhone;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact\ContactPerson;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public string $x_PrincipalTradingAddress;

    public ?string $email;

    public string $webAddress;

    public ContactPerson $contactPerson;

    public OfficeFax $officeFax;

    public OfficePhone $officePhone;
}
