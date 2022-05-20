<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\LicenceAssetType;

class Licence extends LixiDataTransferObject
{
    public ?string $licenceNumber;

    public ?LicenceAssetType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => LicenceAssetType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
