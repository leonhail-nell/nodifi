<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Enum\InstantMessageType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class InstantMessageApplication extends FlexibleDataTransferObject
{
    public ?string $accountID;

    public ?string $accountName;

    public ?InstantMessageType $instantMessageType;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'instantMessageType' => InstantMessageType::tryFrom(data_get($parameters, 'instantMessageType')),
        ]));
    }
}
