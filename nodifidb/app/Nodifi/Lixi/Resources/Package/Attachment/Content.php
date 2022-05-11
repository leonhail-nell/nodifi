<?php

namespace App\Nodifi\Lixi\Resources\Package\Attachment;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Content extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $type;
}
