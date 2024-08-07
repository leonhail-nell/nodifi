<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Enum\PowerOfAttorneyType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class PowerOfAttorney extends LixiDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Types\DealingNumber[]|null */
    public ?array $dealingNumber;

    public ?PowerOfAttorneyType $type;

    public ?string $x_POAHolder;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => PowerOfAttorneyType::tryFrom(data_get($parameters, 'type')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_POAHolder',
        ];
    }
}
