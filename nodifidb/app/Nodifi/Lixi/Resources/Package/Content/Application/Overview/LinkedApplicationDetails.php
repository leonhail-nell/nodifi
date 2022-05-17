<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LinkedApplicationDetails extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $brokerApplicationReferenceNumber;
}
