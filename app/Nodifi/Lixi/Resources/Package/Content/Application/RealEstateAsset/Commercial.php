<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Enum\CommercialType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Commercial extends LixiDataTransferObject
{
    public ?YesNo $landDevelopment;

    public ?string $otherCommercialDetails;

    public ?CommercialType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'landDevelopment' => YesNo::tryFrom(data_get($parameters, 'landDevelopment')),
            'type' => CommercialType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
