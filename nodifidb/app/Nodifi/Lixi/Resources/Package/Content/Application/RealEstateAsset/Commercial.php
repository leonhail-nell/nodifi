<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Enum\CommercialType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Commercial extends FlexibleDataTransferObject
{
    public ?CommercialType $type;

    public ?string $otherCommercialDetails;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => CommercialType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
