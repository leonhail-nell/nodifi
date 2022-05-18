<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Aggregator;

use App\Nodifi\Lixi\Resources\Types\Phone;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?string $email;

    public ?Phone $officeFax;

    public ?Phone $officePhone;

    public ?string $webAddress;

    public ?string $x_Address;
}
