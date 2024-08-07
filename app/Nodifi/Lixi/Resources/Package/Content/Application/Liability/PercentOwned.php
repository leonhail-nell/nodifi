<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Enum\Proportions;
use App\Nodifi\Lixi\LixiDataTransferObject;

class PercentOwned extends LixiDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\PercentOwned\Owner[]|null */
    public ?array $owner;

    public ?Proportions $proportions;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'proportions' => Proportions::tryFrom(data_get($parameters, 'proportions')),
        ]));
    }
}
