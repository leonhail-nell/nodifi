<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Enum\CommercialType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Commercial extends LixiDataTransferObject
{
    public ?string $otherCommercialDetails;

    public ?CommercialType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => CommercialType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
