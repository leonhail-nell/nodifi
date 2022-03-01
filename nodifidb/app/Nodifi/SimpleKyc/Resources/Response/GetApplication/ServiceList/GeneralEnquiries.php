<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GeneralEnquiries extends FlexibleDataTransferObject
{
    /** @var null|\App\Nodifi\SimpleKyc\Resources\Response\Enquiry[] */
    public ?array $Enquiry;
}
