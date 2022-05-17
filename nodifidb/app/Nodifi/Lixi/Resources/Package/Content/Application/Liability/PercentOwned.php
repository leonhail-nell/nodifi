<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Enum\Proportions;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PercentOwned extends FlexibleDataTransferObject
{
    public ?Proportions $proportions;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\PercentOwned\Owner[]|null */
    public ?array $owner;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'proportions' => Proportions::tryFrom(data_get($parameters, 'proportions')),
        ]));
    }
}
