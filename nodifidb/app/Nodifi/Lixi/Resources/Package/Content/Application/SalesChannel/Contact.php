<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;

use App\Nodifi\Lixi\Resources\Phone;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?string $x_Address;

    public ?string $email;

    public ?string $webAddress;

    public ?Phone $fax;

    public ?Phone $mobile;

    public ?Phone $officePhone;
}
