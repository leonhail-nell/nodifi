<?php

namespace App\Nodifi\Lixi\Resources\Package;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SchemaVersion extends FlexibleDataTransferObject
{
    public string $LIXITransactionType;

    public string $LIXIVersion;
}
