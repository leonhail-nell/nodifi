<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Enum\LIXITransactionType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SchemaVersion extends FlexibleDataTransferObject
{
    public ?string $LIXICustomVersion;

    public ?LIXITransactionType $LIXITransactionType;

    public ?string $LIXIVersion;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'LIXITransactionType' => LIXITransactionType::tryFrom(data_get($parameters, 'LIXITransactionType')),
        ]));
    }
}
