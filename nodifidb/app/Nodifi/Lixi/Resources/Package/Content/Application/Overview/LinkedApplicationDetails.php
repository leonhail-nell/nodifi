<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LinkedApplicationDetails extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $brokerApplicationReferenceNumber;
}
