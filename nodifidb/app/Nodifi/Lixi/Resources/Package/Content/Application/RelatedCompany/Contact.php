<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;

use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact\ContactPerson;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact\TradingAddress;
use App\Nodifi\Lixi\Resources\Phone;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?string $x_Address;

    public ?string $x_RegisteredAddress;

    public ?string $email;

    public ?string $webAddress;

    public ?ContactPerson $contactPerson;

    public ?Phone $officeFax;

    public ?Phone $officeMobile;

    public ?Phone $officePhone;

    public ?TradingAddress $tradingAddress;
}
