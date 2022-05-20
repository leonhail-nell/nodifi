<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\LixiDataTransferObject;

class SchemaVersion extends LixiDataTransferObject
{
    public ?string $LIXICustomVersion;

    public ?string $LIXITransactionType;

    public ?string $LIXIVersion;

    public ?string $guidebookCode;

    public ?string $guidebookName;

    public ?string $guidebookVersion;
}
