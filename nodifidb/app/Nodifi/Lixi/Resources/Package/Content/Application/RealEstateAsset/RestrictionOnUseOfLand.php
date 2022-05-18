<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RestrictionOnUseOfLand extends FlexibleDataTransferObject
{
    public ?string $description;

    public ?string $registrationNumber;

    public ?YesNo $restrictionExists;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'restrictionExists' => YesNo::tryFrom(data_get($parameters, 'restrictionExists')),
        ]));
    }
}
