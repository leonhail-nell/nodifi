<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Enum\IndustrialType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Industrial extends FlexibleDataTransferObject
{
    public ?IndustrialType $type;

    public ?string $otherIndustrialDetails;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => IndustrialType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
