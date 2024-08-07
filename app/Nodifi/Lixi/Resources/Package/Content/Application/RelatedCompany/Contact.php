<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact\ContactPerson;
use App\Nodifi\Lixi\Resources\Types\Phone;

class Contact extends LixiDataTransferObject
{
    public ?ContactPerson $contactPerson;

    public ?string $email;

    public ?Phone $officeFax;

    public ?Phone $officeMobile;

    public ?Phone $officePhone;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact\TradingAddress[]|null */
    public ?array $tradingAddress;

    public ?string $webAddress;

    public ?string $x_Address;

    public ?string $x_RegisteredAddress;

    public function references(): array
    {
        return [
            'x_Address',
            'x_RegisteredAddress',
        ];
    }
}
