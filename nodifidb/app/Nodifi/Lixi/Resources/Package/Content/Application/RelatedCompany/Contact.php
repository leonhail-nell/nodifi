<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;

use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact\ContactPerson;
use App\Nodifi\Lixi\Resources\Types\Phone;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?string $x_Address;

    public ?string $x_RegisteredAddress;

    public ?ContactPerson $contactPerson;

    public ?Phone $officeFax;

    public ?Phone $officeMobile;

    public ?Phone $officePhone;

    public ?string $email;

    public ?string $webAddress;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact\TradingAddress[]|null */
    public ?array $tradingAddress;
}
