<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Lease;

use App\Nodifi\Lixi\Enum\LesseeType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Lessee extends LixiDataTransferObject
{
    public ?LesseeType $lesseeType;

    public ?string $x_Lessee;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'lesseeType' => LesseeType::tryFrom(data_get($parameters, 'lesseeType')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Lessee',
        ];
    }
}
