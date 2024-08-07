<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\LixiDataTransferObject;

class SchemaVersion extends LixiDataTransferObject
{
    public ?string $guidebookCode;

    public ?string $guidebookName;

    public ?string $guidebookVersion;

    public ?string $LIXICustomVersion;

    public ?string $LIXITransactionType;

    public ?string $LIXIVersion;
}
