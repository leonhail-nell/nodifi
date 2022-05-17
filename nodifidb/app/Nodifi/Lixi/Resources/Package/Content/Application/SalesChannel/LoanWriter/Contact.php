<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\LoanWriter;

use App\Nodifi\Lixi\Resources\Types\Phone;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?string $x_Address;

    public ?Phone $fax;

    public ?Phone $mobile;

    public ?Phone $officePhone;

    public ?string $email;

    public ?string $webAddress;
}
