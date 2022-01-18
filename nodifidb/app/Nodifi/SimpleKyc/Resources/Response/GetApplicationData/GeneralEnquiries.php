<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class GeneralEnquiries extends DataTransferObject
{
    public string $name;

    public string $type;

    public string $amountAud;

    public string $date;
}
