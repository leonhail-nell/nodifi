<?php

namespace App\Http\Resources\BrokerBible\DataTransferObject;

use Spatie\DataTransferObject\DataTransferObject;

class LenderContact extends DataTransferObject
{
    public string $email;

    public string $name;

    public string $phone;

    public string $position;
}
