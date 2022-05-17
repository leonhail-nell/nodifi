<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\OtherAssetType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OtherAsset extends FlexibleDataTransferObject
{
    public ?OtherAssetType $type;

    public ?string $description;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\OtherAsset\ExtraFeature[]|null */
    public ?array $extraFeature;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => OtherAssetType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
