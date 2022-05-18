<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\LicenceAssetType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Licence extends FlexibleDataTransferObject
{
    public ?string $licenceNumber;

    public ?LicenceAssetType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => LicenceAssetType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
