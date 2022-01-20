<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class GeneralEnquiries extends DataTransferObject
{
    /** @var null|\App\Nodifi\SimpleKyc\Resources\Response\Enquiry[] */
    public ?array $Enquiry;
}
