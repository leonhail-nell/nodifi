<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Enum\PowerOfAttorneyType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PowerOfAttorney extends FlexibleDataTransferObject
{
    public ?string $x_POAHolder;

    public ?PowerOfAttorneyType $type;

    /** @var \App\Nodifi\Lixi\Resources\Types\DealingNumber[]|null */
    public ?array $dealingNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => PowerOfAttorneyType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
