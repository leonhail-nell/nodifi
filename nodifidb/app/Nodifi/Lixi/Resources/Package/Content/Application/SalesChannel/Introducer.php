<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Introducer extends FlexibleDataTransferObject
{
    public ?string $CRMReferenceNumber;

    public ?string $companyName;

    public ?string $contactName;

    public ?string $introducerID;
}
