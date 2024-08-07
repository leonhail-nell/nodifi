<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Enum\IndustrialType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Industrial extends LixiDataTransferObject
{
    public ?string $otherIndustrialDetails;

    public ?IndustrialType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => IndustrialType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
