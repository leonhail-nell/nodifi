<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Company;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Company\Contact\ContactPerson;
use App\Nodifi\Lixi\Resources\Types\Phone;

class Contact extends LixiDataTransferObject
{
    public ?ContactPerson $contactPerson;

    public ?string $email;

    public ?Phone $officeFax;

    public ?Phone $officePhone;

    public ?string $webAddress;

    public ?string $x_Address;

    public function references(): array
    {
        return [
            'x_Address',
        ];
    }
}
