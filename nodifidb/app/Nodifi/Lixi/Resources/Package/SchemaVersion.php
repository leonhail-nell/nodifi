<?php

namespace App\Nodifi\Lixi\Resources\Package;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SchemaVersion extends FlexibleDataTransferObject
{
    public ?string $LIXICustomVersion;

    public ?string $LIXITransactionType;

    public ?string $LIXIVersion;

    public ?string $guidebookCode;

    public ?string $guidebookName;

    public ?string $guidebookVersion;
}
